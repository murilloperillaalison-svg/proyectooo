<?php
require_once 'config/database.php';
require_once 'model/pedidomodel.php';

class pedidocontroller {

    private $model;

    public function __construct() {
        $db = new database();
        $this->model = new pedidomodel($db->getConnection());
    }

    public function insertPedido() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

           $horaActual = date('H:i:s');

$this->model->insertPedido(
    $_POST['fecha'],
    $_POST['idEstado'],
    $_POST['cantidad'],
    $horaActual,
    $_POST['numDocum']
);

        }
    }

    public function listPedidos() {
        if (!empty($_GET['buscar'])) {
            return $this->model->buscarPedidos($_GET['buscar']);
        }
        return $this->model->getPedidos();
    }

    public function editPedidoForm($id) {
        return $this->model->getPedidoById($id);
    }

   public function updatePedido() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        // ⏰ Hora automática Colombia
        $hora = date('H:i:s');

        return $this->model->updatePedido(
            $_POST['idPedido'],
            $_POST['fecha'],
            $_POST['idEstado'],
            $_POST['cantidad'],
            $hora, // 👈 hora automática
            $_POST['numDocum']
        );
    }
}

    public function deletePedido($id) {
        return $this->model->deletePedido($id);
    }
}
