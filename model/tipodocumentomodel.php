<?php

class tipodocumentomodel {

    private $conn;
    private $table = "tipo_documento";

    public function __construct($db) {
        $this->conn = $db;
    }

    // LISTAR
    public function getTiposDocumento() {
        $sql = "SELECT * FROM $this->table";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // INSERTAR
    public function insertTipoDocumento($tipoDocum) {
        $sql = "INSERT INTO $this->table (tipoDocum) VALUES (?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$tipoDocum]);
    }

    // OBTENER POR ID
    public function getTipoDocumentoById($id) {
        $sql = "SELECT * FROM $this->table WHERE idTipoDocum = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ACTUALIZAR
    public function updateTipoDocumento($id, $tipoDocum) {
        $sql = "UPDATE $this->table SET tipoDocum = ? WHERE idTipoDocum = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$tipoDocum, $id]);
    }

    // ELIMINAR
    public function deleteTipoDocumento($id) {
        try {
            $sql = "DELETE FROM $this->table WHERE idTipoDocum = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$id]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {
                return "foreign_error";
            }
            return false;
        }
    }
}
