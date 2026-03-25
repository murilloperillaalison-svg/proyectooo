<?php
require_once 'config/database.php';
require_once 'model/categoriamodel.php';

class categoriacontroller {

    private $db;
    private $categoriamodel;

    public function __construct() {
        $database = new database();
        $this->db = $database->getConnection();
        $this->categoriamodel = new categoriamodel($this->db);
    }

    public function insertCategoria() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $categoria = trim($_POST['categoria']);
            if ($categoria != "") {
                $this->categoriamodel->insertCategoria($categoria);
            }
        }
    }

    public function listCategorias() {
        $buscar = $_GET['buscar'] ?? null;
        return $this->categoriamodel->getCategorias($buscar);
    }

    public function editCategoriaForm($idCategoria) {
        return $this->categoriamodel->getCategoriaById($idCategoria);
    }

    public function updateCategoria() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $idCategoria = $_POST['idCategoria'];
            $categoria = $_POST['categoria'];
            $this->categoriamodel->updateCategoria($idCategoria, $categoria);
        }
    }

    public function deleteCategoria($idCategoria) {
        return $this->categoriamodel->deleteCategoria($idCategoria);
    }
}
