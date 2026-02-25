<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "u856008852_saludtotalweb";
$pass = "Adrian_39356432";
$db   = "u856008852_saludtotalweb";

$conn = new mysqli($host, $user, $pass, $db);

$profesional_id = $_GET['profesional_id'];
$fecha = $_GET['fecha'];

// 1. Definimos todos tus horarios posibles (ajústalos a tu clínica)
$todos_los_horarios = [
        "08:00", "08:20", "08:40",
        "09:00", "09:20", "09:40",
        "10:00", "10:20", "10:40",
        "11:00", "11:20", "11:40"
];

// 2. Consultamos cuáles ya están ocupados en esa fecha para ese médico
$query = "SELECT hora FROM turnos WHERE profesional_id = ? AND fecha = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("is", $profesional_id, $fecha);
$stmt->execute();
$result = $stmt->get_result();

$ocupados = [];
while ($row = $result->fetch_assoc()) {
    $ocupados[] = $row['hora'];
}

// 3. Filtramos: dejamos solo los que NO están ocupados
$disponibles = array_values(array_diff($todos_los_horarios, $ocupados));

echo json_encode($disponibles);