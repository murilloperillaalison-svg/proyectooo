<?php

class cargomodel {

    private $conn;
    private $table_name = "cargo";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Insertar cargo
    public function insertCargo($cargo) {
        $query = "INSERT INTO cargo (cargo) VALUES (?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$cargo]);
    }

    // Listar cargos
    public function getCargos() {
        $query = "SELECT * FROM cargo";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener cargo por ID
    public function getCargoById($idCargo) {
        $query = "SELECT * FROM cargo WHERE idCargo = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$idCargo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar cargo
    public function updateCargo($idCargo, $cargo) {
        $query = "UPDATE cargo SET cargo = ? WHERE idCargo = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$cargo, $idCargo]);
    }

    // Eliminar cargo
    public function deleteCargo($idCargo) {
        $query = "DELETE FROM cargo WHERE idCargo = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$idCargo]);
    }
}
