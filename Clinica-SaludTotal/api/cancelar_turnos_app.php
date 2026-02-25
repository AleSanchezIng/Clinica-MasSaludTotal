<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$host = "localhost";
$user = "u856008852_saludtotalweb";
$pass = "Adrian_39356432";
$db   = "u856008852_saludtotalweb";

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $id = $_POST['id'] ?? null;

    if (!$id) {
        echo json_encode(["success" => false, "message" => "ID no proporcionado"]);
        exit;
    }

    // Actualizamos el estado a 1 (Cancelado)
    $sql = "UPDATE turnos SET estado = 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Turno cancelado"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al actualizar"]);
    }

} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>