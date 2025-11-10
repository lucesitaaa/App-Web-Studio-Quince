<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$usuario = sanitizeInput($_POST['usuario'] ?? '');
$password = sanitizeInput($_POST['password'] ?? '');

if (empty($usuario) || empty($password)) {
    $_SESSION['error'] = 'Usuario y contraseña son requeridos';
    header('Location: login.php');
    exit;
}

try {
    // Verificar si es el administrador
    if ($usuario === ADMIN_USER && $password === ADMIN_PASS) {
        $_SESSION['user_id'] = 'admin';
        $_SESSION['usuario'] = 'admin';
        $_SESSION['is_admin'] = true;
        header('Location: admin_dashboard.php');
        exit;
    }
    
    // Verificar usuario normal en la base de datos
    $pdo = getConnection();
    $stmt = $pdo->prepare("
        SELECT id_usuario, usuario, password, activo 
        FROM usuarios 
        WHERE usuario = ? AND activo = TRUE
    ");
    $stmt->execute([$usuario]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        // Actualizar último acceso
        $stmt = $pdo->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id_usuario = ?");
        $stmt->execute([$user['id_usuario']]);
        
        // Crear sesión
        $_SESSION['user_id'] = $user['id_usuario'];
        $_SESSION['usuario'] = $user['usuario'];
        $_SESSION['is_admin'] = false;
        
        header('Location: index.html');
        exit;
    } else {
        $_SESSION['error'] = 'Usuario o contraseña incorrectos';
        header('Location: login.php');
        exit;
    }
    
} catch (Exception $e) {
    error_log("Error en login: " . $e->getMessage());
    $_SESSION['error'] = 'Error del sistema. Inténtalo más tarde.';
    header('Location: login.php');
    exit;
}
?>