<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "u856008852_saludtotalweb";
$pass = "Adrian_39356432";
$db   = "u856008852_saludtotalweb";

$conn = new mysqli($host, $user, $pass, $db);


if($conn->connect_error){ die(json_encode([])); }

$result = $conn->query("SELECT id, nombre FROM especialidades");
$especialidades = [];
while($row = $result->fetch_assoc()){
    $especialidades[] = $row;
}
echo json_encode($especialidades);
$conn->close();


?>
