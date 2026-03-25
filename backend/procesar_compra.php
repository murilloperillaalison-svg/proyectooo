<?php
error_reporting(E_ALL);
print_r($_SESSION);
ini_set('display_errors', 1);

header('Content-Type: application/json');

if (!isset($_SESSION['numDocum'])) {
    echo json_encode([
        "success" => false,
        "message" => "Usuario no autenticado"
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['carrito']) || empty($data['carrito'])) {
    echo json_encode([
        "success" => false,
        "message" => "Carrito vacío"
    ]);
    exit;
}

$conn = getConnection();
$model = new facturamodel($conn);

$fecha = date("Y-m-d");
$hora  = date("H:i:s");
$numDocum = $_SESSION['numDocum'];

$idFactura = $model->insertFactura($fecha, $hora, $numDocum);

if (!$idFactura) {
    echo json_encode([
        "success" => false,
        "message" => "Error al crear factura"
    ]);
    exit;
}

$total = 0;

foreach ($data['carrito'] as $item) {

    $idProducto = $item['idProducto']; // IMPORTANTE
    $precio     = floatval($item['precio']);
    $cantidad   = intval($item['cantidad']);

    $subtotal = $precio * $cantidad;
    $total += $subtotal;

    $sqlDetalle = "INSERT INTO detallefactura 
                   (idFactura, idProducto, cantidad, precio, subtotal)
                   VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sqlDetalle);

if(!$stmt){
    die("Error en prepare: " . implode(" ", $conn->errorInfo()));
}

$stmt->execute([
    $idFactura,
    $idProducto,
    $cantidad,
    $precio,
    $subtotal
]);
}

/* ACTUALIZAR TOTAL */
$sqlUpdate = "UPDATE factura SET total = ? WHERE idFactura = ?";
$stmt = $conn->prepare($sqlUpdate);
$stmt->execute([$total, $idFactura]);

echo json_encode([
    "success" => true,
    "idFactura" => $idFactura
]);
