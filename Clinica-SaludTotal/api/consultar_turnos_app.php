<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
date_default_timezone_set('America/Argentina/Buenos_Aires'); // O tu zona horaria

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "localhost";
$user = "u856008852_saludtotalweb";
$pass = "Adrian_39356432";
$db   = "u856008852_saludtotalweb";

try {
    $conn = new mysqli($host, $user, $pass, $db);

    // $dni = $_GET['dni'] ?? '';
    $dni = trim($_GET['dni'] ?? ''); // trim elimina espacios al principio y al final

    if (empty($dni)) {
        echo json_encode(["success" => false, "message" => "DNI no proporcionado", "turnos" => []]);
        exit;
    }

    // Ajustamos la consulta a tu estructura real:
    // 1. Usamos 't.dni' porque así se llama en tu DESCRIBE.
    // 2. Usamos 't.especialidad' directamente si es un varchar.
    // 3. Traemos el nombre del profesional desde su tabla usando profesional_id.
    // $sql = "SELECT t.fecha, t.hora, 'Confirmado' as estado, t.especialidad, p.nombre as profesional 
    //         FROM turnos t
    //         INNER JOIN profesionales p ON t.profesional_id = p.id
    //         WHERE t.dni = ?";
    
    // Filtramos por DNI y que la fecha sea igual o mayor a la fecha actual
    // $sql = "SELECT t.id, t.fecha, t.hora, t.estado, t.especialidad, p.nombre as profesional
    //     FROM turnos t
    //     LEFT JOIN profesionales p ON t.profesional_id = p.id
    //     WHERE t.dni = ? 
    //     AND t.fecha >= CURDATE()
    //     ORDER BY t.fecha ASC, t.hora ASC";
    
    // Usamos MIN(t.estado) porque 0 (Activo) es menor que 1 (Cancelado). 
    // Al agrupar por fecha y hora, si existe un 0, mostrará ese.
    $sql = "SELECT 
                MAX(t.id) as id, 
                t.fecha, 
                t.hora, 
                MIN(t.estado) as estado, 
                t.especialidad, 
                p.nombre as profesional
            FROM turnos t
            LEFT JOIN profesionales p ON t.profesional_id = p.id
            WHERE t.dni = ? 
            AND t.fecha >= CURDATE()
            GROUP BY t.fecha, t.hora, t.especialidad, p.nombre
            ORDER BY t.fecha ASC, t.hora ASC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $dni);
    $stmt->execute();
    $result = $stmt->get_result();

    $turnos = [];
    while($row = $result->fetch_assoc()) {
        $turnos[] = $row;
    }

    echo json_encode([
        "success" => count($turnos) > 0,
        "turnos" => $turnos,
        "message" => count($turnos) > 0 ? "Turnos encontrados" : "No se encontraron turnos para este DNI"
    ]);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage(),
        "turnos" => []
    ]);
}
?>