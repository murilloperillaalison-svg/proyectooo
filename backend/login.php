<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['correo']) || trim($data['correo']) === '') {
    echo json_encode(['success' => false, 'message' => 'El correo es requerido']);
    exit;
}

if (!isset($data['password']) || trim($data['password']) === '') {
    echo json_encode(['success' => false, 'message' => 'La contraseña es requerida']);
    exit;
}

$correo   = trim($data['correo']);
$password = trim($data['password']);

$conn = getConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos']);
    exit;
}

$stmt = $conn->prepare("
    SELECT numDocum, NombreCompleto, correo, pass, idCargo
    FROM usuario
    WHERE correo = ?
");

if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => $conn->error
    ]);
    exit;
}

$stmt->bind_param("s", $correo);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'El correo no está registrado']);
    exit;
}

$stmt->bind_result(
    $numDocum,
    $nombreCompleto,
    $correoDB,
    $passDB,
    $idCargo
);

$stmt->fetch();

if (!password_verify($password, $passDB)) {
    echo json_encode(['success' => false, 'message' => 'Contraseña incorrecta']);
    exit;
}

session_start();
session_regenerate_id(true);

$_SESSION['numDocum']       = $numDocum;
$_SESSION['NombreCompleto'] = $nombreCompleto;
$_SESSION['correo']         = $correoDB;
$_SESSION['idCargo']        = $idCargo;

echo json_encode([
    'success' => true,
    'usuario' => [
        'id'     => $numDocum,
        'nombre' => $nombreCompleto,
        'correo' => $correoDB,
        'rol'    => (int)$idCargo
    ]
]);

$stmt->close();
$conn->close();
exit;