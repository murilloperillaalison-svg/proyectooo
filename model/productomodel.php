<?php

class productomodel {
    private $conn;
    private $table_name = "producto";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Insertar producto
    public function insertProducto($nombre, $descripcion, $PrecioUni, $foto, $idCategoria, $idMarca, $stock) {
        
        $query = "INSERT INTO " . $this->table_name . " 
        (nombre, descripcion, PrecioUni, foto, idCategoria, idMarca, stock)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $nombre, 
            $descripcion, 
            $PrecioUni, 
            $foto, 
            $idCategoria, 
            $idMarca, 
            $stock
        ]);
    }

    // Listar productos
    public function getProductos() {
        $query = "SELECT * FROM producto WHERE estado = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarProductos($nombre) {
        $query = "SELECT * FROM producto WHERE nombre LIKE ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(["%$nombre%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar productos por ID o nombre
    public function buscarProducto($buscar) {
        $query = "SELECT * FROM producto 
                  WHERE estado = 1
                  AND (idProducto LIKE ? OR nombre LIKE ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(["%$buscar%", "%$buscar%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Eliminar producto por ID
    public function deleteProductoById($idProducto) {
        try {
            $query = "UPDATE producto SET estado = 0 WHERE idProducto = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$idProducto]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Error deleteProductoById: " . $e->getMessage());
            return false;
        }
    }

    // Obtener producto por ID
    public function getProductoById($idProducto) {
        $query = "SELECT * FROM producto WHERE idProducto = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$idProducto]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar producto
   public function updateProducto($idProducto, $nombre, $descripcion, $PrecioUni, $foto, $idCategoria, $idMarca, $stock) {
    $query = "UPDATE producto SET 
                nombre = ?, 
                descripcion = ?, 
                PrecioUni = ?, 
                foto = ?,
                idCategoria = ?, 
                idMarca = ?, 
                stock = ?
              WHERE idProducto = ?";

    $stmt = $this->conn->prepare($query);
    return $stmt->execute([
        $nombre,
        $descripcion,
        $PrecioUni,
        $foto,
        $idCategoria,
        $idMarca,
        $stock,
        $idProducto
    ]);
}

    // Obtener stock actual
    public function obtenerStockActual($idProducto) {
        $query = "SELECT stock FROM producto WHERE idProducto = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$idProducto]);
        $producto = $stmt->fetch(PDO::FETCH_ASSOC);
        return $producto ? (int)$producto['stock'] : null;
    }

    // Descontar stock de forma segura
    public function descontarStock($idProducto, $cantidad) {
        try {
            $query = "UPDATE producto
                      SET stock = stock - ?
                      WHERE idProducto = ?
                      AND stock >= ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$cantidad, $idProducto, $cantidad]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Error descontarStock: " . $e->getMessage());
            return false;
        }
    }
}