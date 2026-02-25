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

if($conn->connect_error){ die(json_encode([])); }

$esp_id = intval($_GET['especialidad_id'] ?? 0);
if($esp_id <= 0){ echo json_encode([]); exit; }

$result = $conn->query("SELECT id, nombre FROM profesionales WHERE especialidad_id = $esp_id");
$profesionales = [];
while($row = $result->fetch_assoc()){
    $profesionales[] = $row;
}
echo json_encode($profesionales);
$conn->close();
?>
