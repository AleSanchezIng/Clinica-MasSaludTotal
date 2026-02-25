<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "localhost";
$user = "u856008852_saludtotalweb";
$pass = "Adrian_39356432";
$db   = "u856008852_saludtotalweb";

$conn = new mysqli($host, $user, $pass, $db);

$dni = $_POST['dni'] ?? '';

if(!$dni){
    echo "<tr><td colspan='5' class='text-center'>Falta ingresar DNI</td></tr>";
    exit;
}

$hoy = date("Y-m-d");

// MODIFICACIÓN: Quitamos "AND t.estado = 0" para que traiga todos los estados
// Pero mantenemos "t.fecha >= ?" para que solo sean de hoy en adelante
// $sql = "SELECT t.fecha, t.hora, p.nombre AS profesional, t.especialidad, t.estado
//         FROM turnos t
//         JOIN profesionales p ON t.profesional_id = p.id
//         WHERE t.dni = ? AND t.fecha >= ?
//         ORDER BY t.fecha ASC, t.hora ASC";

// NUEVA CONSULTA CON GROUP BY Y MIN(ESTADO)
// Esto colapsa los turnos repetidos en la misma fecha/hora y prioriza el estado 0
$sql = "SELECT t.fecha, t.hora, p.nombre AS profesional, t.especialidad, MIN(t.estado) as estado
        FROM turnos t
        JOIN profesionales p ON t.profesional_id = p.id
        WHERE t.dni = ? AND t.fecha >= ?
        GROUP BY t.fecha, t.hora, p.nombre, t.especialidad
        ORDER BY t.fecha ASC, t.hora ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $dni, $hoy);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows == 0){
    echo "<tr><td colspan='5' class='text-center'>No tienes turnos próximos (ni activos ni cancelados)</td></tr>";
    exit;
}

while($row = $res->fetch_assoc()){
    // Lógica de colores según el estado guardado en la BD
    // Asumiendo que 0 es ACTIVO y cualquier otro número (como 1) es CANCELADO
    if($row['estado'] == 0){
        // Fila verde clarito para activos
        // $claseFila = "table-success";
        // $textoEstado = "ACTIVO";
        $estado_label = "<span class='badge bg-success'>Activo</span>";
    } else {
        // Fila roja clarito para cancelados
        // $claseFila = "table-danger";
        // $textoEstado = "CANCELADO";
        $estado_label = "<span class='badge bg-danger'>Cancelado</span>";
    }

    $fechaFormateada = date("d/m/Y", strtotime($row['fecha']));
    $horaFormateada = substr($row['hora'], 0, 5);

    echo "<tr>
            <td>{$fechaFormateada}</td>
            <td>{$horaFormateada} hs</td>
            <td>{$row['profesional']}</td>
            <td>{$row['especialidad']}</td>
            <td>{$estado_label}</td>
          </tr>";
}
?>