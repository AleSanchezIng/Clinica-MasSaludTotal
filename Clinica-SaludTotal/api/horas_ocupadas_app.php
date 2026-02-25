<?php
header('Content-Type: application/json; charset=utf-8');
// Error reporting activado para pruebas, cámbialo a 0 en producción
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "u856008852_saludtotalweb";
$pass = "Adrian_39356432";
$db   = "u856008852_saludtotalweb";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Error de conexión"]);
    exit;
}

// Recibimos los datos
$profesionalId = isset($_GET['profesionalId']) ? $_GET['profesionalId'] : null;
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : null;

$horas = [];

if ($profesionalId && $fecha) {
    // $sql = "SELECT hora FROM turnos WHERE profesional_id = ? AND fecha = ?";
    $sql = "SELECT hora FROM turnos WHERE profesional_id = ? AND fecha = ? AND estado = 0";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $profesionalId, $fecha);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        // Tomamos solo HH:mm (08:00)
        $horas[] = substr($row['hora'], 0, 5);
    }
    $stmt->close();
}

echo json_encode([
    "success" => true,
    "horas_ocupadas" => $horas
]);

$conn->close();
?>
