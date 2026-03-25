<?php

require_once 'config/database.php';
require_once 'model/cargomodel.php';

class cargocontroller {

    private $db;
    private $cargomodel;

    public function __construct() {
        $database = new database();
        $this->db = $database->getConnection();
        $this->cargomodel = new cargomodel($this->db);
    }

    // Insertar cargo
    public function insertCargo() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $cargo = $_POST['cargo'];
            $this->cargomodel->insertCargo($cargo);
        }
    }

    // Listar cargos
    public function listCargos() {
        return $this->cargomodel->getCargos();
    }

    // Formulario editar cargo
    public function editCargoForm($idCargo) {
        return $this->cargomodel->getCargoById($idCargo);
    }

    // Actualizar cargo
    public function updateCargo() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $idCargo = $_POST['idCargo'];
            $cargo = $_POST['cargo'];
            $this->cargomodel->updateCargo($idCargo, $cargo);
        }
    }

    // Eliminar cargo
    public function deleteCargo() {
        if (isset($_GET['idCargo'])) {
            $this->cargomodel->deleteCargo($_GET['idCargo']);
        }
    }
}
