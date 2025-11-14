
<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'studio_quince'); // CAMBIA ESTO
define('DB_USER', 'root');
define('DB_PASS', ''); // En XAMPP/WAMP por defecto está vacío
define('DB_CHARSET', 'utf8mb4');

define('SITE_URL', 'http://localhost'); // Cambiar por tu URL
define('ADMIN_USER', 'Arturo Valdez');
define('ADMIN_PASS','V4ld3z123');

// Función para obtener la conexión PDO
function getConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
        
    } catch (PDOException $e) {
        error_log("Error de conexión: " . $e->getMessage());
        throw new Exception("Error de conexión a la base de datos");
    }
}

// Función para sanitizar inputs
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Función para validar email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Función para validar teléfono (10 dígitos)
function validatePhone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return strlen($phone) === 10;
}

// Configuración de zona horaria
date_default_timezone_set('America/Mexico_City');

// Manejo de errores en desarrollo (cambia a false en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>