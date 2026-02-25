<?php
header('Content-Type: application/json');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "localhost";
$user = "u856008852_saludtotalweb";
$pass = "Adrian_39356432";
$db   = "u856008852_saludtotalweb";

$conn = new mysqli($host, $user, $pass, $db);

$id = intval($_POST['id'] ?? 0);

if(!$id){
    echo json_encode(["mensaje" => "ID de turno inválido"]);
    exit;
}

// NO ELIMINAMOS: Cambiamos el estado a 1 (Cancelado)
$stmt = $conn->prepare("UPDATE turnos SET estado = 1 WHERE id = ?");
$stmt->bind_param("i", $id);

if($stmt->execute()){
    echo json_encode(["mensaje" => "El turno ha sido cancelado con éxito"]);
} else {
    echo json_encode(["mensaje" => "Error al intentar cancelar el turno"]);
}

$stmt->close();
$conn->close();
?>