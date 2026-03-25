<?php

require_once 'config/database.php';
require_once 'model/entradamodel.php';
require_once 'model/productomodel.php';
require_once 'model/usermodel.php';

class entradacontroller {

    private $model;
    private $productoModel;
    private $userModel;

    public function __construct() {
        $db = (new database())->getConnection();
        $this->model = new entradamodel($db);
        $this->productoModel = new productomodel($db);
        $this->userModel = new usermodel($db);
    }

    public function list() {
        return $this->model->getEntradas();
    }

    public function form() {
        return [
            'productos' => $this->productoModel->getProductos(),
            'usuarios'  => $this->userModel->getUsuarios()
        ];
    }

    public function insert() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->insertEntrada(
                $_POST['fecha'],
                $_POST['cantEntrada'],
                $_POST['idProducto'],
                $_POST['numDocum']
            );
        }
    }

    // FORMULARIO EDITAR
    public function editForm($id) {
        return [
            'entrada'   => $this->model->getEntradaById($id),
            'productos' => $this->productoModel->getProductos(),
            'usuarios'  => $this->userModel->getUsuarios()
        ];
    }

    // ACTUALIZAR
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->updateEntrada(
                $_POST['idEntrada'],
                $_POST['fecha'],
                $_POST['cantEntrada'],
                $_POST['idProducto'],
                $_POST['numDocum']
            );
        }
    }

    public function delete($id) {
        return $this->model->deleteEntrada($id);
    }
}
