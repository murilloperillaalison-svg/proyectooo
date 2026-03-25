<?php
// config.php - Configuración de la base de datos
ini_set('display_errors', 0);
error_reporting(0);

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'u243468983_ferremarin');
define('DB_PASS', 'Ferremarin246810.*');
define('DB_NAME', 'u243468983_ferremarin');

// Crear conexión
function getConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        // Verificar conexión
        if ($conn->connect_error) {
            throw new Exception("Error de conexión: " . $conn->connect_error);
        }
        
        // Establecer charset UTF-8
        $conn->set_charset("utf8mb4");
        
        return $conn;
    } catch (Exception $e) {
        error_log($e->getMessage());
        return null;
    }
}
