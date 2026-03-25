<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once "config.php";

try {
    $conn = getConnection();
    
    if (!$conn) {
        echo json_encode([
            "success" => false,
            "message" => "❌ No se pudo conectar a la base de datos"
        ]);
        exit;
    }

    // Verificar tablas
    $result = $conn->query("SHOW TABLES LIKE 'password_resets'");
    $result2 = $conn->query("SHOW TABLES LIKE 'usuario'");
    
    // Contar usuarios
    $countResult = $conn->query("SELECT COUNT(*) as total FROM usuario");
    $count = $countResult->fetch_assoc()['total'];

    echo json_encode([
        "success" => true,
        "message" => "✅ Todo está listo",
        "database_status" => [
            "password_resets" => ($result->num_rows > 0) ? "✅ Existe" : "❌ No existe",
            "usuario" => ($result2->num_rows > 0) ? "✅ Existe" : "❌ No existe",
            "total_usuarios" => $count
        ]
    ]);

    $conn->close();

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "❌ Error: " . $e->getMessage()
    ]);
}
?>