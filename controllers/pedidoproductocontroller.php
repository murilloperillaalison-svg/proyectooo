<?php
require_once 'config/database.php';
require_once 'model/pedidoproductomodel.php';
require_once 'model/productomodel.php';

class pedidoproductocontroller {

    private $model;
    private $productoModel;

    public function __construct() {
        $db = new database();
        $conn = $db->getConnection();

        $this->model = new pedidoproductomodel($conn);
        $this->productoModel = new productomodel($conn);
    }

   public function insertPedidoProducto() {
    if (
        isset($_POST['idPedido']) &&
        isset($_POST['idProducto'])
    ) {
        $this->model->insertPedidoProducto(
            $_POST['idPedido'],
            $_POST['idProducto']
        );
    }
}


    public function getProductosPedido($idPedido) {
        return $this->model->getProductosByPedido($idPedido);
    }

    public function getProductos() {
        return $this->productoModel->getProductos();
    }

    public function deletePedidoProducto($id) {
        return $this->model->deletePedidoProducto($id);
    }
}
