<?php
header('Content-Type: application/json');
require_once "config.php";

try {
    $data   = json_decode(file_get_contents("php://input"), true);
    $correo = $data['correo'] ?? null;

    if (!$correo) {
        echo json_encode(["success" => false, "message" => "El correo es requerido"]);
        exit;
    }

    $conn = getConnection();
    if (!$conn) {
        echo json_encode(["success" => false, "message" => "Error de conexión"]);
        exit;
    }

    // Verificar que el correo existe
    $stmt = $conn->prepare("SELECT numDocum FROM usuario WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        echo json_encode(["success" => false, "message" => "No existe una cuenta con ese correo"]);
        $stmt->close(); $conn->close(); exit;
    }
    $stmt->close();

    // Crear tabla si no existe
    $conn->query("
        CREATE TABLE IF NOT EXISTS password_resets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) NOT NULL,
            token VARCHAR(64) NOT NULL,
            expires_at DATETIME NOT NULL,
            used TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Eliminar tokens anteriores
    $del = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
    $del->bind_param("s", $correo);
    $del->execute();
    $del->close();

    // Generar token
    $token     = bin2hex(random_bytes(32));
    $expiresAt = date("Y-m-d H:i:s", strtotime("+1 hour"));

    $ins = $conn->prepare("INSERT INTO password_resets (email, token, expires_at, used) VALUES (?, ?, ?, 0)");
    $ins->bind_param("sss", $correo, $token, $expiresAt);

    if ($ins->execute()) {
        echo json_encode(["success" => true, "token" => $token]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al generar token: " . $ins->error]);
    }

    $ins->close();
    $conn->close();

} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}
?>