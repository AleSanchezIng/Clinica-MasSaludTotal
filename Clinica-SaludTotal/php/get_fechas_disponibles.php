<?php
// Conexión a la base de datos
$host = "localhost";
$user = "u856008852_saludtotalweb";
$pass = "Adrian_39356432";
$db   = "u856008852_saludtotalweb";

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){ die("Error de conexión: ".$conn->connect_error); }

$profesional_id = $_GET['profesional_id'];

date_default_timezone_set('America/Argentina/Tucuman');

$anio = date('Y');
$mes = date('m');

$primer_dia = "$anio-$mes-01";
$ultimo_dia = date("Y-m-t", strtotime($primer_dia));

// Traer los días de atención del profesional
$sql = "SELECT dia_semana FROM dias_atencion WHERE profesional_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $profesional_id);
$stmt->execute();
$result = $stmt->get_result();

$dias_atencion = [];
while ($row = $result->fetch_assoc()) {
    $dias_atencion[] = $row['dia_semana'];
}

// Mapeo número de día -> nombre
$dias_nombre = [
    1 => "Lunes",
    2 => "Martes",
    3 => "Miércoles",
    4 => "Jueves",
    5 => "Viernes",
    6 => "Sábado",
    7 => "Domingo"
];

$fechas_disponibles = [];

$fecha_actual = strtotime($primer_dia);
$fecha_fin = strtotime($ultimo_dia);

while ($fecha_actual <= $fecha_fin) {
    $numero_dia = date('N', $fecha_actual); // 1 (lunes) a 7 (domingo)

    if (in_array($numero_dia, $dias_atencion)) {
        $fecha_formateada = date('Y-m-d', $fecha_actual);

        $fechas_disponibles[] = [
            "fecha" => $fecha_formateada,
            "dia" => $dias_nombre[$numero_dia]
        ];
    }

    $fecha_actual = strtotime("+1 day", $fecha_actual);
}

echo json_encode($fechas_disponibles);
?>
