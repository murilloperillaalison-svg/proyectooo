<?php
// verificar_usuario.php - Verifica si un correo existe en la base de datos

require_once 'config.php';

// Obtener datos del POST
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['correo']) || empty($data['correo'])) {
    echo json_encode([
        'success' => false,
        'message' => 'El correo es requerido'
    ]);
    exit;
}

$correo = trim($data['correo']);

// Conectar a la base de datos
$conn = getConnection();

if (!$conn) {
    echo json_encode([
        'success' => false,
        'message' => 'Error de conexión a la base de datos'
    ]);
    exit;
}

// Preparar consulta
$stmt = $conn->prepare("SELECT idUsuario, NombreCompleto, correo FROM usuario WHERE correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $usuario = $result->fetch_assoc();
    echo json_encode([
        'success' => true,
        'existe' => true,
        'message' => 'Usuario encontrado',
        'usuario' => [
            'id' => $usuario['idUsuario'],
            'nombre' => $usuario['NombreCompleto'],
            'correo' => $usuario['correo']
        ]
    ]);
} else {
    echo json_encode([
        'success' => true,
        'existe' => false,
        'message' => 'El correo no está registrado'
    ]);
}

$stmt->close();
$conn->close();
?>