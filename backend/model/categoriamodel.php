<?php
class categoriamodel {
    private $conn;
    private $table_name = "categoria";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Insertar categoría
    public function insertCategoria($categoria) {
        $query = "INSERT INTO " . $this->table_name . " (categoria) VALUES (?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$categoria]);
    }

    // Listar categorías
    public function getCategorias() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY categoria ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
