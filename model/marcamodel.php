<?php

class marcamodel {
    private $conn;
    private $table = "marca";

    public function __construct($db) {
        $this->conn = $db;
    }

    // INSERTAR
    public function insertMarca($marca) {
        $sql = "INSERT INTO marca (marca) VALUES (?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$marca]);
    }

    // LISTAR
    public function getMarcas() {
        $sql = "SELECT * FROM marca";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // BUSCAR
    public function buscarMarca($buscar) {
        $sql = "SELECT * FROM marca WHERE marca LIKE ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["%$buscar%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // OBTENER POR ID
    public function getMarcaById($idMarca) {
        $sql = "SELECT * FROM marca WHERE idMarca = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$idMarca]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ACTUALIZAR
    public function updateMarca($idMarca, $marca) {
        $sql = "UPDATE marca SET marca = ? WHERE idMarca = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$marca, $idMarca]);
    }

    // ELIMINAR
    public function deleteMarca($idMarca) {
        try {
            $sql = "DELETE FROM marca WHERE idMarca = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$idMarca]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {
                return "foreign_error";
            }
            return false;
        }
    }
}
