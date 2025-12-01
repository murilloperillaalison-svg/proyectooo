<?php

require_once 'config/database.php';
require_once 'model/productomodel.php';


class productocontroller {
    private $db;
    private $productomodel;

    public function __construct() {
        $database = new database();
        $this->db = $database->getConnection();
        $this->productomodel = new productomodel($this->db);
    }

    public function insertProducto() {

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $cantProducto = $_POST['cantProducto'];
            $PrecioUni = $_POST['PrecioUni'];
            $idCategoria = $_POST['idCategoria'];
            $idMarca = $_POST['idMarca'];
            $stock = $_POST['stock'];

            // foto
            $foto = null;

            if (!empty($_FILES['foto']['name'])) {
                $ruta = "photo/" . basename($_FILES['foto']['name']);
                move_uploaded_file($_FILES['foto']['tmp_name'], $ruta);
                $foto = $ruta;
            }

            $this->productomodel->insertProducto(
                $nombre, 
                $descripcion, 
                $cantProducto, 
                $PrecioUni, 
                $foto, 
                $idCategoria, 
                $idMarca, 
                $stock
            );
        }
    }

    public function listProductos() {

    if (isset($_GET['buscar']) && $_GET['buscar'] !== "") {
        return $this->productomodel->buscarProductos($_GET['buscar']);
    }

    return $this->productomodel->getProductos();
}


public function deleteProducto()
{
    if (!empty($_POST['codigo'])) {

        $codigo = $_POST['codigo'];

        if ($this->model->deleteProducto($codigo)) {
            echo "<script>alert('Producto eliminado correctamente');</script>";
        } else {
            echo "<script>alert('No se pudo eliminar el producto');</script>";
        }

    } else {
        echo "<script>alert('Debe ingresar un código');</script>";
    }

    $this->verProducto();
}


}
