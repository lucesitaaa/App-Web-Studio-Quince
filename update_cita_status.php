<?php
require_once 'config.php';

header('Content-Type: application/json');

// Verificar que el usuario sea administrador
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$cita_id = (int)($_POST['cita_id'] ?? 0);
$status = sanitizeInput($_POST['status'] ?? '');

$valid_statuses = ['pendiente', 'confirmada', 'cancelada', 'completada'];

if (!in_array($status, $valid_statuses)) {
    echo json_encode(['success' => false, 'message' => 'Estado inválido']);
    exit;
}

if ($cita_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID de cita inválido']);
    exit;
}

try {
    $pdo = getConnection();
    
    $stmt = $pdo->prepare("UPDATE citas SET estado = ? WHERE id_cita = ?");
    $result = $stmt->execute([$status, $cita_id]);
    
    if ($result && $stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Estado actualizado correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'No se pudo actualizar el estado']);
    }
    
} catch (Exception $e) {
    error_log("Error actualizando estado: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error del sistema']);
}
?>