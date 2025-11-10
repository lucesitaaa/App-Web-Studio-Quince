<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

try {
    $pdo = getConnection();
    
    // Validar y limpiar datos
    $nombre = sanitizeInput($_POST['nombre'] ?? '');
    $nombre_quince = sanitizeInput($_POST['quince'] ?? '');
    $telefono = sanitizeInput($_POST['telefono'] ?? '');
    $email = sanitizeInput($_POST['correo'] ?? '');
    $fecha_evento = sanitizeInput($_POST['fecha'] ?? '');
    $hora_evento = sanitizeInput($_POST['hora'] ?? '');
    $paquete = sanitizeInput($_POST['paquete'] ?? '');
    $servicio = sanitizeInput($_POST['servicio'] ?? '');
    
    // Validaciones
    if (empty($nombre) || empty($nombre_quince) || empty($telefono) || empty($email) || empty($fecha_evento)) {
        throw new Exception('Todos los campos obligatorios deben ser completados');
    }
    
    if (!validateEmail($email)) {
        throw new Exception('El email no tiene un formato válido');
    }
    
    if (!validatePhone($telefono)) {
        throw new Exception('El teléfono debe tener 10 dígitos');
    }
    
    // Convertir fecha del formato de flatpickr
    $fecha_formateada = date('Y-m-d', strtotime($fecha_evento));
    if (!$fecha_formateada) {
        throw new Exception('Formato de fecha inválido');
    }
    
    // Validar que la fecha no sea en el pasado
    if ($fecha_formateada < date('Y-m-d')) {
        throw new Exception('La fecha del evento no puede ser en el pasado');
    }
    
    // Validar hora
    if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $hora_evento)) {
        throw new Exception('Formato de hora inválido');
    }
    
    // Verificar disponibilidad de fecha y hora
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM citas 
        WHERE fecha_evento = ? AND hora_evento = ? AND estado != 'cancelada'
    ");
    $stmt->execute([$fecha_formateada, $hora_evento]);
    
    if ($stmt->fetchColumn() > 0) {
        throw new Exception('La fecha y hora seleccionada ya está ocupada');
    }
    
    // Obtener IDs de paquete y servicio
    $id_paquete = null;
    $id_servicio = null;
    
    if (!empty($paquete)) {
        $stmt = $pdo->prepare("SELECT id_paquete FROM paquetes WHERE nombre = ?");
        $stmt->execute([$paquete]);
        $result = $stmt->fetch();
        $id_paquete = $result ? $result['id_paquete'] : null;
    }
    
    if (!empty($servicio)) {
        $stmt = $pdo->prepare("SELECT id_servicio FROM servicios WHERE nombre = ?");
        $stmt->execute([$servicio]);
        $result = $stmt->fetch();
        $id_servicio = $result ? $result['id_servicio'] : null;
    }
    
    // Insertar cita
    $stmt = $pdo->prepare("
        INSERT INTO citas (
            nombre, nombre_quince, telefono, email, fecha_evento, 
            hora_evento, id_paquete, id_servicio, estado
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pendiente')
    ");
    
    $stmt->execute([
        $nombre, $nombre_quince, $telefono, $email, 
        $fecha_formateada, $hora_evento, $id_paquete, $id_servicio
    ]);
    
    
    echo json_encode([
        'success' => true,
        'message' => 'Cita agendada exitosamente'
    ]);
    
} catch (Exception $e) {
    error_log("Error en ticket.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>

