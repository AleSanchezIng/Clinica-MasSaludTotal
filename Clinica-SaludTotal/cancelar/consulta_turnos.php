<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = "localhost";
$user = "u856008852_saludtotalweb";
$pass = "Adrian_39356432";
$db   = "u856008852_saludtotalweb";

$conn = new mysqli($host, $user, $pass, $db);

$dni = $_POST['dni'] ?? '';
if(!$dni){
    echo "<tr><td colspan='6' class='text-center'>Falta ingresar DNI</td></tr>";
    exit;
}

$hoy = date("Y-m-d");

// EXPLICACIÓN DE LA CONSULTA:
// 1. Quitamos el JOIN de especialidades (usamos t.especialidad que ya tiene el nombre).
// 2. Filtramos por fecha >= hoy (solo se cancela lo que no pasó).
// 3. Filtramos por estado = 0 (solo se cancela lo que está activo).
$sql = "SELECT t.id, t.fecha, t.hora, p.nombre AS profesional, t.especialidad
        FROM turnos t
        JOIN profesionales p ON t.profesional_id = p.id
        WHERE t.dni = ? AND t.fecha >= ? AND t.estado = 0
        ORDER BY t.fecha ASC, t.hora ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $dni, $hoy);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows == 0){
    echo "<tr><td colspan='6' class='text-center'>No tienes turnos pendientes para cancelar.</td></tr>";
    exit;
}

while($row = $res->fetch_assoc()){
    $fechaF = date("d/m/Y", strtotime($row['fecha']));
    $horaF = substr($row['hora'], 0, 5);

    echo "<tr>
            <td>{$fechaF}</td>
            <td>{$horaF} hs</td>
            <td>{$row['profesional']}</td>
            <td>{$row['especialidad']}</td>
            <td><span class='badge bg-success'>Activo</span></td>
            <td>
                <button class='btn btn-danger btn-sm cancelar' data-id='{$row['id']}'>
                    Cancelar Turno
                </button>
            </td>
          </tr>";
}
?>