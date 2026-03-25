<?php
class categoriamodel {

    private $conn;
    private $table_name = "categoria";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function insertCategoria($categoria) {
        $query = "INSERT INTO categoria (categoria) VALUES (?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$categoria]);
    }

    public function getCategorias($buscar = null) {
        if ($buscar) {
            $query = "SELECT * FROM categoria 
                      WHERE categoria LIKE ? 
                      ORDER BY categoria ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute(["%$buscar%"]);
        } else {
            $query = "SELECT * FROM categoria ORDER BY categoria ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategoriaById($idCategoria) {
        $query = "SELECT * FROM categoria WHERE idCategoria = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$idCategoria]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateCategoria($idCategoria, $categoria) {
        $query = "UPDATE categoria SET categoria = ? WHERE idCategoria = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$categoria, $idCategoria]);
    }

    public function deleteCategoria($idCategoria) {
        try {
            $query = "DELETE FROM categoria WHERE idCategoria = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$idCategoria]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {
                return "foreign_error";
            }
            return false;
        }
    }
}
