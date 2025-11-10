

<?php
require_once 'config.php';

// Verificar que el usuario sea administrador
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: login.php');
    exit;
}
try {
    $pdo = getConnection();
    
    // Obtener estadísticas
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM citas");
    $total_citas = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as pendientes FROM citas WHERE estado = 'pendiente'");
    $citas_pendientes = $stmt->fetch()['pendientes'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as confirmadas FROM citas WHERE estado = 'confirmada'");
    $citas_confirmadas = $stmt->fetch()['confirmadas'];
    
    // Obtener citas recientes con información de paquetes y servicios
    $stmt = $pdo->query("
        SELECT c.*,p.nombre as paquete_nombre, p.precio as paquete_precio, s.nombre as servicio_nombre, s.precio as servicio_precio
        FROM citas c
        LEFT JOIN paquetes p ON c.id_paquete = p.id_paquete
        LEFT JOIN servicios s ON c.id_servicio = s.id_servicio
        ORDER BY c.fecha_cita DESC
        LIMIT 50
    ");
    $citas = $stmt->fetchAll();
    
} catch (Exception $e) {
    error_log("Error en admin dashboard: " . $e->getMessage());
    $error = "Error al cargar los datos";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Studio Quince</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #450061ff 25%, #4e009bff 100%);
            min-height: 100vh;
            color: #333;
        }
        
        .header {
            background: rgba(75, 0, 98, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            color: #ffffffff;
            font-size: 1.8rem;
        }
        
        .header .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: #ffffffff ;
        }
        
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s;
        }
        
        .logout-btn:hover {
            background: #c0392b;
        }
        
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #000000ff;
        }
        
        .stat-card h3 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #333;
        }
        
        .stat-card p {
            color: #666;
            font-size: 1.1rem;
        }
        
        .citas-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .citas-header {
            background: #1a01aaff;
            color: white;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-container {
            overflow-x: auto;
            max-height: 600px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
            position: sticky;
            top: 0;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .status {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status.pendiente {
            background: #fff3cd;
            color: #856404;
        }
        
        .status.confirmada {
            background: #d4edda;
            color: #155724;
        }
        
        .status.cancelada {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status.completada {
            background: #cce5ff;
            color: #004085;
        }
        
        .action-btn {
            padding: 0.3rem 0.8rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 0 0.2rem;
            font-size: 0.8rem;
            transition: all 0.3s;
        }
        
        .btn-confirm {
            background: #28a745;
            color: white;
        }
        
        .btn-cancel {
            background: #dc3545;
            color: white;
        }
        
        .btn-complete {
            background: #007bff;
            color: white;
        }
        
        .action-btn:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 0 0.5rem;
            }
            
            .header {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
            }
            
            .stats {
                grid-template-columns: 1fr;
            }
            
            th, td {
                padding: 0.5rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-crown"></i> Panel de Administración</h1>
        <div class="user-info">
            <span>Bienvenido, Arturo Valdez</span>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </div>
    </div>

    <div class="container">
        <?php if (isset($error)): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 5px; margin-bottom: 2rem;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="stats">
            <div class="stat-card">
                <i class="fas fa-calendar-alt"></i>
                <h3><?php echo $total_citas; ?></h3>
                <p>Total de Citas</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-clock"></i>
                <h3><?php echo $citas_pendientes; ?></h3>
                <p>Citas Pendientes</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-circle"></i>
                <h3><?php echo $citas_confirmadas; ?></h3>
                <p>Citas Confirmadas</p>
            </div>
        </div>

        <div class="citas-section">
            <div class="citas-header">
                <h2> Gestión de Citas</h2>
                <button onclick="location.reload()" class="action-btn btn-complete">
                    <i class="fas fa-sync-alt"></i> Actualizar
                </button>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Quinceañera</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Fecha de la Cita</th>
                            <th>Hora</th>
                            <th>Paquete</th>
                            <th>Servicio</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($citas as $cita): ?>
                        <tr>
                            <td>#<?php echo $cita['id_cita']; ?></td>
                            <td><?php echo htmlspecialchars($cita['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($cita['nombre_quince']); ?></td>
                            <td><?php echo htmlspecialchars($cita['telefono']); ?></td>
                            <td><?php echo htmlspecialchars($cita['email']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($cita['fecha_evento'])); ?></td>
                            <td><?php echo date('H:i', strtotime($cita['hora_evento'])); ?></td>
                            <td><?php echo htmlspecialchars($cita['paquete_nombre'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($cita['servicio_nombre'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($cita['precio_total']); ?></td>
                            <td>
                                <span class="status <?php echo $cita['estado']; ?>">
                                    <?php echo ucfirst($cita['estado']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($cita['estado'] === 'pendiente'): ?>
                                    <button class="action-btn btn-confirm" onclick="updateStatus(<?php echo $cita['id_cita']; ?>, 'confirmada')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                <?php endif; ?>
                                <?php if ($cita['estado'] === 'confirmada'): ?>
                                    <button class="action-btn btn-complete" onclick="updateStatus(<?php echo $cita['id_cita']; ?>, 'completada')">
                                        <i class="fas fa-flag-checkered"></i>
                                    </button>
                                <?php endif; ?>
                                <?php if ($cita['estado'] !== 'cancelada' && $cita['estado'] !== 'completada'): ?>
                                    <button class="action-btn btn-cancel" onclick="updateStatus(<?php echo $cita['id_cita']; ?>, 'cancelada')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function updateStatus(citaId, newStatus) {
            if (confirm(`¿Estás seguro de cambiar el estado de la cita #${citaId}?`)) {
                fetch('update_cita_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `cita_id=${citaId}&status=${newStatus}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }
    </script>
</body>
</html>