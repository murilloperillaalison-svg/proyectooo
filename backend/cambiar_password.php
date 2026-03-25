<?php
header('Content-Type: application/json');
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['token']) || !isset($data['password'])) {
        echo json_encode(["success" => false, "message" => "Datos incompletos"]);
        exit;
    }

    $token    = $data['token'];
    $password = $data['password'];

    if (strlen($password) < 6) {
        echo json_encode(["success" => false, "message" => "La contraseña debe tener al menos 6 caracteres"]);
        exit;
    }

    $conn = getConnection();
    if (!$conn) {
        echo json_encode(["success" => false, "message" => "Error de conexión"]);
        exit;
    }

    // Buscar token válido
    $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND used = 0 AND expires_at > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(["success" => false, "message" => "Token inválido o expirado"]);
        $stmt->close(); $conn->close(); exit;
    }

    $row   = $result->fetch_assoc();
    $email = $row['email'];
    $stmt->close();

    // ✅ Guardar contraseña con HASH seguro
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $update = $conn->prepare("UPDATE usuario SET pass = ? WHERE correo = ?");
    $update->bind_param("ss", $passwordHash, $email);

    if (!$update->execute() || $update->affected_rows === 0) {
        echo json_encode(["success" => false, "message" => "No se pudo actualizar la contraseña"]);
        $update->close(); $conn->close(); exit;
    }
    $update->close();

    // Marcar token como usado
    $mark = $conn->prepare("UPDATE password_resets SET used = 1 WHERE token = ?");
    $mark->bind_param("s", $token);
    $mark->execute();
    $mark->close();
    $conn->close();

    echo json_encode(["success" => true, "message" => "Contraseña actualizada correctamente"]);

} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}
?>