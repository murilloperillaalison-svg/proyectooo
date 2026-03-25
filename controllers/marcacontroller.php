<?php
require_once 'config/database.php';
require_once 'model/marcamodel.php';

class marcacontroller {
    private $db;
    private $model;

    public function __construct() {
        $database = new database();
        $this->db = $database->getConnection();
        $this->model = new marcamodel($this->db);
    }

    public function insertMarca() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->insertMarca($_POST['marca']);
        }
    }

    public function listMarcas() {
        if (!empty($_GET['buscar'])) {
            return $this->model->buscarMarca($_GET['buscar']);
        }
        return $this->model->getMarcas();
    }

    public function editMarcaForm($idMarca) {
        return $this->model->getMarcaById($idMarca);
    }

    public function updateMarca() {
        $this->model->updateMarca($_POST['idMarca'], $_POST['marca']);
    }

    public function deleteMarca($idMarca) {
        return $this->model->deleteMarca($idMarca);
    }
}
