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

    // Insertar categoría
    public function insertCategoria() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $categoria = trim($_POST['categoria']);

            if ($categoria !== "") {
                $this->categoriamodel->insertCategoria($categoria);
            }
        }
    }

    // Listar categorías
    public function listCategorias() {
        return $this->categoriamodel->getCategorias();
    }
}
?>
