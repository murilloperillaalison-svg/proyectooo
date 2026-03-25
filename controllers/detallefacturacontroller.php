<?php
require_once 'config/database.php';
require_once 'model/detallefacturamodel.php';

class detallefacturacontroller {
    private $model;

    public function __construct() {
        $db = new database();
        $this->model = new detallefacturamodel($db->getConnection());
    }

    public function insertDetalle() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (
                !isset($_POST['idProducto']) ||
                !isset($_POST['cantidadProduc']) ||
                !isset($_POST['precioUni']) ||
                !isset($_POST['idFactura'])
            ) {
                die("Datos incompletos para registrar el detalle de factura.");
            }

            $this->model->insertDetalle(
                $_POST['idProducto'],
                $_POST['cantidadProduc'],
                $_POST['precioUni'],
                $_POST['idFactura']
            );

            $this->model->actualizarTotalFactura($_POST['idFactura']);

            header("Location: /index.php?action=listdetallefactura&idFactura=" . $_POST['idFactura']);
            exit;
        }
    }

    public function listDetalles($idFactura) {
        return $this->model->getDetallesByFactura($idFactura);
    }

    public function deleteDetalle($idDetalleFactura, $idFactura) {
        $this->model->deleteDetalle($idDetalleFactura);
        $this->model->actualizarTotalFactura($idFactura);
        header("Location: /index.php?action=listdetallefactura&idFactura=" . $idFactura);
        exit;
    }
}