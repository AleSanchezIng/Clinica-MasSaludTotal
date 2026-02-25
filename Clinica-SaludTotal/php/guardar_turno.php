<?php
// Conexión a la base de datos
$host = "localhost";
$user = "u856008852_saludtotalweb";
$pass = "Adrian_39356432";
$db   = "u856008852_saludtotalweb";

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){ die("Error de conexión: ".$conn->connect_error); }

// Captura de datos del formulario HTML
$nombre   = $_POST['nombre'] ?? '';
$dni      = $_POST['dni'] ?? '';
$email    = $_POST['email'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$especialidad_id = intval($_POST['especialidad'] ?? 0);
$profesional_id  = intval($_POST['profesional'] ?? 0);
$fecha    = $_POST['fecha'] ?? '';
$hora     = $_POST['hora'] ?? '';

// 1. Obtener el nombre de la especialidad desde su ID (ya que tu tabla guarda el texto)
$especialidad_nombre = '';
if($especialidad_id){
    $res_esp = $conn->query("SELECT nombre FROM especialidades WHERE id=$especialidad_id");
    if($row_esp = $res_esp->fetch_assoc()){
        $especialidad_nombre = $row_esp['nombre'];
    }
}

// 2. Validación de campos obligatorios
if(!$nombre || !$dni || !$email || !$telefono || !$especialidad_nombre || !$profesional_id || !$fecha || !$hora){
    die("Faltan datos obligatorios para procesar el turno.");
}

// --- VALIDACIÓN: ¿El paciente ya tiene un turno de esta especialidad hoy? ---
$check_duplicado = $conn->prepare("SELECT id FROM turnos WHERE dni = ? AND especialidad = ? AND fecha = ? AND estado = 0");
$check_duplicado->bind_param("sss", $dni, $especialidad_nombre, $fecha);
$check_duplicado->execute();
$res_duplicado = $check_duplicado->get_result();

if($res_duplicado->num_rows > 0){
    echo "<script>
            alert('Atención: Ya tienes un turno reservado para la especialidad de $especialidad_nombre el día $fecha. No puedes solicitar más de uno para la misma especialidad el mismo día.');
            window.history.back();
          </script>";
    exit;
}
$check_duplicado->close();


// 3. Verificar si el turno sigue disponible (estado 0 = activo)
$stmt = $conn->prepare("SELECT id FROM turnos WHERE fecha=? AND hora=? AND profesional_id=? AND estado=0");
$stmt->bind_param("ssi", $fecha, $hora, $profesional_id);
$stmt->execute();
$res = $stmt->get_result();
if($res->num_rows > 0){
    die("El turno ya no está disponible, por favor elija otro.");
}
$stmt->close();

// 4. INSERTAR (Ajustado exactamente a tu DESCRIBE turnos)
// Columnas: nombre, dni, telefono, email, especialidad, fecha, hora, profesional_id, estado
$stmt2 = $conn->prepare("INSERT INTO turnos (nombre, dni, telefono, email, especialidad, fecha, hora, profesional_id, estado) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)");

// Explicación de bind_param:
// nombre(s), dni(s), telefono(s), email(s), especialidad(s), fecha(s), hora(s), profesional_id(i)
$stmt2->bind_param("sssssssi", 
    $nombre, 
    $dni, 
    $telefono, 
    $email, 
    $especialidad_nombre, 
    $fecha, 
    $hora, 
    $profesional_id
);

if($stmt2->execute()){
    echo "<script>alert('¡Turno reservado con éxito!'); window.location.href='index.html';</script>";
} else {
    echo "Error al guardar: " . $stmt2->error;
}

$stmt2->close();
$conn->close();
?>
