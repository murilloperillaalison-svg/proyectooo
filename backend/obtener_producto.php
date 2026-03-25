<?php
// backend/obtener_producto.php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$host     = "localhost";
$db       = "u243468983_ferremarin";
$user     = "u243468983_ferremarin";
$password = "Ferremarin246810.*";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("
        SELECT 
            p.idProducto,
            p.nombre,
            p.descripcion,
            p.PrecioUni,
            p.foto,
            p.stock,
            p.idCategoria,
            p.idMarca,
            c.categoria,
            m.marca
        FROM producto p
        LEFT JOIN categoria c ON p.idCategoria = c.idCategoria
        LEFT JOIN marca m ON p.idMarca = m.idMarca
        WHERE p.estado = 1
        ORDER BY p.idProducto ASC
    ");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(["success" => true, "productos" => $productos]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>