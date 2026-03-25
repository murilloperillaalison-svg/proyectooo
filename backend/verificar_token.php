<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once "config.php";

try {
    $token = $_GET['token'] ?? null;

    if (!$token) {
        echo json_encode([
            "success" => false,
            "message" => "Token no proporcionado"
        ]);
        exit;
    }

    $conn = getConnection();
    
    if (!$conn) {
        echo json_encode([
            "success" => false,
            "message" => "Error de conexión"
        ]);
        exit;
    }

    $stmt = $conn->prepare("
        SELECT id, email 
        FROM password_resets
        WHERE token = ?
        AND used = 0
        AND expires_at > NOW()
    ");
    
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode([
            "success" => true,
            "message" => "Token válido"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Token inválido o expirado"
        ]);
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error del servidor: " . $e->getMessage()
    ]);
}
?>