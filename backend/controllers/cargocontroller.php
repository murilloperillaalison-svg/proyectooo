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

    public function insertCargo() {

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $cargo = $_POST['cargo'];

            $this->cargomodel->insertCargo($cargo);
        }
    }

    public function listCargos() {
        return $this->cargomodel->getCargos();
    }
}
