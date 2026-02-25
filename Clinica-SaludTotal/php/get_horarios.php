<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);



header('Content-Type: application/json');
$host = "localhost";
$user = "u856008852_saludtotalweb";
$pass = "Adrian_39356432";
$db   = "u856008852_saludtotalweb";

$conn = new mysqli($host, $user, $pass, $db);

// $res = $conn->query("SHOW CREATE TABLE horarios");
// $row = $res->fetch_assoc();
// var_dump($row);
// exit;

// $res = $conn->query("SELECT DATABASE()");
// $row = $res->fetch_row();
// var_dump($row);
// exit;



if($conn->connect_error){ 
    echo json_encode(["error" => "Error de conexión: ".$conn->connect_error]);
    exit;
}



// Recibimos los datos de la web
$fecha_post = $_GET['fecha'];
$prof_id = $_GET['profesional_id'];

// 1. Convertir fecha al número de día (0=Dom, 1=Lun, ..., 6=Sáb)
$numero_dia = date('w', strtotime($fecha_post));

// 2. Consultar la "regla" de este médico para este día
$query_config = "SELECT hora_inicio, hora_fin, duracion_turno 
                 FROM dias_atencion 
                 WHERE profesional_id = '$prof_id' 
                 AND dia_semana = '$numero_dia' LIMIT 1";

$res_config = mysqli_query($conn, $query_config);

if (mysqli_num_rows($res_config) == 0) {
    // El médico no atiende ese dia
    echo json_encode(['error' => 'no_atiende']);
    exit;
}

$config = mysqli_fetch_assoc($res_config);
$inicio = $config['hora_inicio']; // ej: 08:00:00
$fin = $config['hora_fin'];       // ej: 12:00:00
$intervalo = $config['duracion_turno']; // ej: 30

// 3. GENERAR EL LISTADO DE HORARIOS DISPONIBLES
$horarios_generados = [];
$hora_actual = strtotime($inicio);
$hora_cierre = strtotime($fin);

while($hora_actual < $hora_cierre) {
    $horarios_generados[] = date('H:i', $hora_actual);
    // Sumamos los minutos configurados
    $hora_actual = strtotime("+$intervalo minutes", $hora_actual);
}

// 4. FILTRAR LOS QUE YA ESTÁN RESERVADOS EN LA TABLA 'TURNOS'
$query_ocupados = "SELECT hora FROM turnos 
                   WHERE profesional_id = '$prof_id' 
                   AND fecha = '$fecha_post' 
                   AND estado = 0";
$res_ocupados = mysqli_query($conn, $query_ocupados);

$ocupados = [];
while($row = mysqli_fetch_assoc($res_ocupados)) {
    // Tomamos solo HH:MM para comparar
    $ocupados[] = substr($row['hora'], 0, 5);
}

// 5. Devolvemos solo los horarios libres
$disponibles = array_values(array_diff($horarios_generados, $ocupados));

header('Content-Type: application/json');
// echo json_encode($disponibles);


// RESPUESTA LÓGICA
if (empty($disponibles)) {
    // Atiende pero no quedan espacios libres
    echo json_encode(['error' => 'agotado']);
} else {
    // Todo bien, enviamos los horarios
    echo json_encode($disponibles);
}
?>
