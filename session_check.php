<?php
require_once 'config.php';

// Función para verificar si el usuario está logueado
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Función para verificar si es administrador
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

// Función para requerir login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Función para requerir permisos de admin
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: login.php');
        exit;
    }
}

// Función para obtener información del usuario actual
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'usuario' => $_SESSION['usuario'] ?? '',
        'is_admin' => $_SESSION['is_admin'] ?? false
    ];
}

// Función para mostrar mensajes flash
function showFlashMessage($type = 'info') {
    $types = ['error', 'success', 'info', 'warning'];
    
    foreach ($types as $msgType) {
        if (isset($_SESSION[$msgType])) {
            $class = 'alert-' . $msgType;
            echo '<div class="alert ' . $class . '">';
            echo htmlspecialchars($_SESSION[$msgType]);
            echo '</div>';
            unset($_SESSION[$msgType]);
        }
    }
}

// Función para establecer mensaje flash
function setFlashMessage($message, $type = 'info') {
    $_SESSION[$type] = $message;
}
?>