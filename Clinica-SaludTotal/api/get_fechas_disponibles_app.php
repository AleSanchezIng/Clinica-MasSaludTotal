<?php
header('Content-Type: application/json; charset=utf-8');

$host = "localhost";
$user = "u856008852_saludtotalweb";
$pass = "Adrian_39356432";
$db   = "u856008852_saludtotalweb";

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){ 
    die(json_encode(["error" => "Error de conexión"])); 
}

$profesional_id = isset($_GET['profesional_id']) ? intval($_GET['profesional_id']) : 0;

date_default_timezone_set('America/Argentina/Tucuman');

$anio = date('Y');
$mes = date('m');
// $primer_dia = "$anio-$mes-01";
$primer_dia = date('Y-m-d'); // <--- ESTO toma la fecha de HOY
$ultimo_dia = date("Y-m-t", strtotime($primer_dia));
// $ultimo_dia = date("Y-m-t", strtotime("+2 months", strtotime("$anio-$mes-01")));

// 1. Traer los días de atención del profesional
$sql = "SELECT dia_semana FROM dias_atencion WHERE profesional_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $profesional_id);
$stmt->execute();
$result = $stmt->get_result();

$dias_atencion = [];
while ($row = $result->fetch_assoc()) {
    $dias_atencion[] = $row['dia_semana'];
}

$dias_nombre = [
    1 => "Lunes", 2 => "Martes", 3 => "Miércoles", 
    4 => "Jueves", 5 => "Viernes", 6 => "Sábado", 7 => "Domingo"
];

$fechas_disponibles = [];
$fecha_actual_ts = strtotime($primer_dia);
$fecha_fin_ts = strtotime($ultimo_dia);

// 2. Recorrer los días del mes
while ($fecha_actual_ts <= $fecha_fin_ts) {
    $numero_dia = date('N', $fecha_actual_ts);

    if (in_array($numero_dia, $dias_atencion)) {
        $fecha_formateada = date('Y-m-d', $fecha_actual_ts);

        // --- NUEVA LÓGICA: Contar turnos para esta fecha ---
        $sql_count = "SELECT COUNT(*) as total FROM turnos WHERE fecha = ? AND profesional_id = ?";
        $stmt_count = $conn->prepare($sql_count);
        $stmt_count->bind_param("si", $fecha_formateada, $profesional_id);
        $stmt_count->execute();
        $res_count = $stmt_count->get_result();
        $fila_count = $res_count->fetch_assoc();
        $cantidad_turnos = $fila_count['total'];

        $fechas_disponibles[] = [
            "fecha" => $fecha_formateada,
            "dia" => $dias_nombre[$numero_dia],
            "esta_lleno" => ($cantidad_turnos >= 12) // Si hay 12 o más, es true
        ];
    }
    $fecha_actual_ts = strtotime("+1 day", $fecha_actual_ts);
}

echo json_encode($fechas_disponibles);
?>