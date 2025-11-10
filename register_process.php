<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registro.php');
    exit;
}

$usuario = sanitizeInput($_POST['usuario'] ?? '');
$email = sanitizeInput($_POST['email'] ?? '');
$password = sanitizeInput($_POST['password'] ?? '');

// Validaciones
$errors = [];

if (empty($usuario)) {
    $errors[] = 'El nombre de usuario es requerido';
} elseif (strlen($usuario) < 3) {
    $errors[] = 'El nombre de usuario debe tener al menos 3 caracteres';
}

if (empty($email)) {
    $errors[] = 'El email es requerido';
} elseif (!validateEmail($email)) {
    $errors[] = 'El formato del email no es válido';
}

if (empty($password)) {
    $errors[] = 'La contraseña es requerida';
} elseif (strlen($password) < 6) {
    $errors[] = 'La contraseña debe tener al menos 6 caracteres';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['form_data'] = $_POST;
    header('Location: registro.php');
    exit;
}

try {
    $pdo = getConnection();
    
    // Verificar si el usuario ya existe
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE usuario = ? OR email = ?");
    $stmt->execute([$usuario, $email]);
    
    if ($stmt->fetchColumn() > 0) {
        $_SESSION['error'] = 'El usuario o email ya están registrados';
        $_SESSION['form_data'] = $_POST;
        header('Location: registro.php');
        exit;
    }
    
    // Hashear la contraseña
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insertar usuario
    $stmt = $pdo->prepare("
        INSERT INTO usuarios (usuario, email, password) 
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$usuario, $email, $hashed_password]);
    
    $_SESSION['success'] = 'Usuario registrado exitosamente. Puedes iniciar sesión.';
    header('Location: login.php');
    exit;
    
} catch (Exception $e) {
    error_log("Error en registro: " . $e->getMessage());
    $_SESSION['error'] = 'Error del sistema. Inténtalo más tarde.';
    header('Location: registro.php');
    exit;
}
?>