<?php
// Desactivar visualización de errores directos para que no rompan el JSON
ini_set('display_errors', 0);
header('Content-Type: application/json');

$host = "localhost";
$user = "u856008852_saludtotalweb";
$pass = "Adrian_39356432";
$db   = "u856008852_saludtotalweb";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Error de conexión"]);
    exit;
}

// 1. IMPORTANTE: Usar $_REQUEST o leer el raw input si usas Retrofit con @Body
// Si usas @Field en Android, $_POST está bien.
$nombre        = $_POST['nombre'] ?? '';
$dni           = $_POST['dni'] ?? '';
$telefono      = $_POST['telefono'] ?? ''; // NUEVO
$email         = $_POST['email'] ?? '';    // NUEVO
$especialidad  = $_POST['especialidad'] ?? '';
$fecha         = $_POST['fecha'] ?? '';
$hora          = $_POST['hora'] ?? '';
$profesionalId = $_POST['profesional_id'] ?? '';

// 2. Validación estricta
if (empty($nombre) || empty($dni) || empty($telefono) || empty($email) || empty($fecha) || empty($hora) || empty($profesionalId)) {
    echo json_encode([
        "success" => false,
        "message" => "Faltan datos obligatorios. Recibido ID: $profesionalId"
    ]);
    exit;
}

try {
    // --- BLOQUE DE VALIDACIÓN  ---
    // --- VALIDACIÓN CON NOMBRE DE MÉDICO ---
    // $sql_check = "SELECT hora, profesional_id FROM turnos WHERE dni = ? AND especialidad = ? AND fecha = ? LIMIT 1";
    // Solo buscamos turnos que NO estén cancelados
    $sql_check = "SELECT hora, profesional_id FROM turnos WHERE dni = ? AND especialidad = ? AND fecha = ? AND estado = 0 LIMIT 1";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("sss", $dni, $especialidad, $fecha);
    $stmt_check->execute();
    $res_check = $stmt_check->get_result();

    if ($res_check->num_rows > 0) {
        $row_check = $res_check->fetch_assoc();
        $hora_ex = substr($row_check['hora'], 0, 5);
        $prof_id = $row_check['profesional_id'];

        // Opcional: Buscar el nombre del profesional si no lo tienes en la tabla turnos
        $sql_prof = "SELECT nombre FROM profesionales WHERE id = ?";
        $stmt_p = $conn->prepare($sql_prof);
        $stmt_p->bind_param("i", $prof_id);
        $stmt_p->execute();
        $res_p = $stmt_p->get_result();
        $nom_prof = ($res_p->num_rows > 0) ? $res_p->fetch_assoc()['nombre'] : "el profesional seleccionado";

        echo json_encode([
            "success" => false,
            "message" => "Ya tienes un turno para $especialidad con $nom_prof el día $fecha a las $hora_ex hs."
        ]);
        exit;
    }
    // // Traemos la hora del turno existente
    // $sql_check = "SELECT hora FROM turnos WHERE dni = ? AND especialidad = ? AND fecha = ? LIMIT 1";
    // $stmt_check = $conn->prepare($sql_check);
    // $stmt_check->bind_param("sss", $dni, $especialidad, $fecha);
    // $stmt_check->execute();
    // $res_check = $stmt_check->get_result();

    // if ($res_check->num_rows > 0) {
    //     $row_check = $res_check->fetch_assoc();
    //     $hora_existente = substr($row_check['hora'], 0, 5); // Formato 08:00
        
    //     echo json_encode([
    //         "success" => false,
    //         "message" => "Usted ya posee un turno para $especialidad el día $fecha a las $hora_existente hs."
    //     ]);
    //     exit;
    // }
    // --- FIN DE VALIDACIÓN ---
    
    // 3. Preparar la consulta
    // $stmt = $conn->prepare("INSERT INTO turnos (nombre, dni, telefono, email, especialidad, fecha, hora, profesional_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt = $conn->prepare("INSERT INTO turnos (nombre, dni, telefono, email, especialidad, fecha, hora, profesional_id, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)");
    
    // Verificamos si la preparación falló
    if (!$stmt) {
        throw new Exception($conn->error);
    }

    // 4. Bind de parámetros (Asegúrate de que $profesionalId sea entero)
    $profIdInt = (int)$profesionalId;
    // "sssssi" -> nombre(s), dni(s), especialidad(s), fecha(s), hora(s), profesional_id(i)
    $stmt->bind_param("sssssssi", $nombre, $dni, $telefono, $email, $especialidad, $fecha, $hora, $profIdInt);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Turno guardado correctamente"
        ]);
    } else {
        throw new Exception($stmt->error);
    }

} catch (Exception $e) {
    // Si algo falla, devolvemos el error en formato JSON, no un error 500 pelado
    echo json_encode([
        "success" => false,
        "message" => "Error en BD: " . $e->getMessage()
    ]);
} finally {
    if (isset($stmt)) $stmt->close();
    $conn->close();
}