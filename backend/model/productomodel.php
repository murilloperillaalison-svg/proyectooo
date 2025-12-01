<?php

class productomodel {
    private $conn;
    private $table_name = "producto";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Insertar producto
    public function insertProducto($nombre, $descripcion, $cantProducto, $PrecioUni, $foto, $idCategoria, $idMarca, $stock) {
        
        $query = "INSERT INTO " . $this->table_name . " 
        (nombre, descripcion, cantProducto, PrecioUni, foto, idCategoria, idMarca, stock)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $nombre, 
            $descripcion, 
            $cantProducto, 
            $PrecioUni, 
            $foto, 
            $idCategoria, 
            $idMarca, 
            $stock
        ]);
    }

    // Listar productos
    public function getProductos() {
        $query = "SELECT * FROM " . $this->table_name;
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

public function deleteProducto($codigoProducto){
    $sql = "DELETE FROM productos WHERE codigo = :codigo";
    $stmt = $this->db->prepare($sql);
    $stmt->bindParam(':codigo', $codigoProducto);
    return $stmt->execute();
}


}
