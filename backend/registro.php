<?php
// backend/registro.php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config.php';

$data = json_decode(file_get_contents('php://input'), true);

// Campos requeridos
$camposRequeridos = ['nombre', 'correo', 'password', 'telefono', 'direccion', 'tipo_doc', 'num_doc'];

foreach ($camposRequeridos as $campo) {
    if (!isset($data[$campo]) || trim($data[$campo]) === '') {
        echo json_encode([
            'success' => false,
            'message' => "El campo $campo es requerido"
        ]);
        exit;
    }
}

$nombre    = trim($data['nombre']);
$correo    = trim($data['correo']);
$password  = trim($data['password']);
$telefono  = trim($data['telefono']);
$direccion = trim($data['direccion']);
$tipoDoc   = trim($data['tipo_doc']);
$numDoc    = trim($data['num_doc']);

// Validar correo
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'El correo no es válido']);
    exit;
}

// Validar contraseña
if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'La contraseña debe tener al menos 6 caracteres']);
    exit;
}

// Conexión
$conn = getConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos']);
    exit;
}

/* =====================================================
   Verificar si ya existe correo
===================================================== */
$stmt = $conn->prepare("SELECT numDocum FROM usuario WHERE correo = ?");

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => $conn->error]);
    exit;
}

$stmt->bind_param("s", $correo);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Este correo ya está registrado']);
    $stmt->close();
    $conn->close();
    exit;
}

$stmt->close();

/* =====================================================
   Tipo de documento
===================================================== */
switch ($tipoDoc) {
    case 'CC':  $idTipoDocum = 1; break;
    case 'TI':  $idTipoDocum = 2; break;
    case 'RC':  $idTipoDocum = 3; break;
    case 'CE':  $idTipoDocum = 4; break;
    case 'PAS':
    case 'PASS': $idTipoDocum = 5; break;
    default:    $idTipoDocum = 1;
}

/* =====================================================
   Password con HASH
===================================================== */
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

/* =====================================================
   Cargo normal
===================================================== */
$idCargo = 8;

/* =====================================================
   INSERT REAL (incluye numDocum)
===================================================== */
$stmt = $conn->prepare("
    INSERT INTO usuario
    (numDocum, NombreCompleto, correo, telefono, direccion, pass, idTipoDocum, idCargo)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => $conn->error]);
    $conn->close();
    exit;
}

$stmt->bind_param(
    "issssssi",
    $numDoc,
    $nombre,
    $correo,
    $telefono,
    $direccion,
    $passwordHash,
    $idTipoDocum,
    $idCargo
);

if ($stmt->execute()) {

    echo json_encode([
        'success' => true,
        'message' => 'Usuario registrado exitosamente',
        'usuario' => [
            'id'     => $numDoc,
            'nombre' => $nombre,
            'correo' => $correo
        ]
    ]);

} else {

    echo json_encode([
        'success' => false,
        'message' => 'Error al registrar usuario: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();