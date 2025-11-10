<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$fecha = sanitizeInput($_GET['fecha'] ?? '');

if (empty($fecha)) {
    echo json_encode(['success' => false, 'message' => 'Fecha requerida']);
    exit;
}

// Validar formato de fecha
$fecha_formateada = date('Y-m-d', strtotime($fecha));
if (!$fecha_formateada) {
    echo json_encode(['success' => false, 'message' => 'Formato de fecha inválido']);
    exit;
}

try {
    $pdo = getConnection();
    
    // Obtener horarios ocupados para esa fecha
    $stmt = $pdo->prepare("
        SELECT hora_evento 
        FROM citas 
        WHERE fecha_evento = ? AND estado != 'cancelada'
    ");
    $stmt->execute([$fecha_formateada]);
    $horarios_ocupados = array_column($stmt->fetchAll(), 'hora_evento');
    
    // Generar horarios disponibles basados en el día de la semana
    $fechaObj = new DateTime($fecha_formateada);
    $diaSemana = (int)$fechaObj->format('w'); // 0=Domingo, 6=Sábado
    
    $horarios_disponibles = [];
    $horaInicio = 9; // 9:00 AM
    $horaFin = 19; // 7:00 PM por defecto
    
    // Horarios especiales para fines de semana
    if ($diaSemana === 0 || $diaSemana === 5 || $diaSemana === 6) {
        $horaFin = 17; // 5:00 PM para viernes, sábado y domingo
    }
    
    // Generar horarios cada 30 minutos
    for ($hora = $horaInicio; $hora < $horaFin; $hora++) {
        for ($minuto = 0; $minuto < 60; $minuto += 30) {
            $tiempo = sprintf('%02d:%02d:00', $hora, $minuto);
            $tiempo_display = sprintf('%02d:%02d', $hora, $minuto);
            
            // Verificar si el horario no está ocupado
            if (!in_array($tiempo, $horarios_ocupados)) {
                $horarios_disponibles[] = [
                    'value' => $tiempo_display,
                    'text' => $tiempo_display
                ];
            }
        }
    }
    
    // Información sobre restricciones
    $info = '';
    if ($diaSemana === 0 || $diaSemana === 5 || $diaSemana === 6) {
        $info = 'Horarios de fin de semana: 9:00 AM - 5:00 PM';
    } else {
        $info = 'Horarios entre semana: 9:00 AM - 7:00 PM';
    }
    
    echo json_encode([
        'success' => true,
        'horarios' => $horarios_disponibles,
        'info' => $info,
        'is_weekend' => ($diaSemana === 0 || $diaSemana === 5 || $diaSemana === 6)
    ]);
    
} catch (Exception $e) {
    error_log("Error obteniendo horarios: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error del sistema']);
}
?>