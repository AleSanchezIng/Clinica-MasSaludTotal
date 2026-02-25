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

// DEFINIMOS EL DICCIONARIO (Esto faltaba adentro)
$nombres_dias = [7 => "Dom", 1 => "Lun", 2 => "Mar", 3 => "Mié", 4 => "Jue", 5 => "Vie", 6 => "Sáb"];

$result = $conn->query("SELECT id, nombre FROM profesionales WHERE especialidad_id = $esp_id");
$profesionales = [];

while($row = $result->fetch_assoc()){
    
    // DEFINIMOS LA VARIABLE $p_id 
    $p_id = $row['id'];
    
    // --- Buscamos los días de atención para este médico ---
    $res_dias = $conn->query("SELECT dia_semana FROM dias_atencion WHERE profesional_id = $p_id ORDER BY dia_semana");
    $dias_texto = [];
    while($d = $res_dias->fetch_assoc()){
        $num_dia = $d['dia_semana'];
        if(isset($nombres_dias[$num_dia])){
            $dias_texto[] = $nombres_dias[$num_dia];
        }
    }
    
    // Si tiene días cargados, se los pegamos al nombre
    if(!empty($dias_texto)){
        $row['nombre'] = $row['nombre'] . " (" . implode(', ', $dias_texto) . ")";
    }
    
    
    
    $profesionales[] = $row;
}
echo json_encode($profesionales);
$conn->close();
?>
