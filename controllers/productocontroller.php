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

    // INSERTAR PRODUCTO
    public function insertProducto() {

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $nombre      = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $PrecioUni   = $_POST['PrecioUni'];
            $idCategoria = $_POST['idCategoria'];
            $idMarca     = $_POST['idMarca'];
            $stock       = $_POST['stock'];

            // FOTO
            $foto = null;
            
            if (!empty($_FILES['foto']['name'])) {
                $nombreLimpio = str_replace(' ', '_', basename($_FILES['foto']['name']));
                $ruta = "photo/" . $nombreLimpio;
                move_uploaded_file($_FILES['foto']['tmp_name'], $ruta);
                $foto = $ruta;
            }

            $this->productomodel->insertProducto(
                $nombre,
                $descripcion,
                $PrecioUni,
                $foto,
                $idCategoria,
                $idMarca,
                $stock
            );
        }
    }

    // LISTAR / BUSCAR PRODUCTOS
    public function listProductos() {
        if (isset($_GET['buscar']) && $_GET['buscar'] !== "") {
            return $this->productomodel->buscarProductos($_GET['buscar']);
        }
        return $this->productomodel->getProductos();
    } 

    // Mostrar formulario editar producto
    public function editProductoForm($idProducto) {
        return $this->productomodel->getProductoById($idProducto);
    }

    // Actualizar producto
    public function updateProducto() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $idProducto  = $_POST['idProducto'];
            $nombre      = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $PrecioUni   = $_POST['PrecioUni'];
            $idCategoria = $_POST['idCategoria'];
            $idMarca     = $_POST['idMarca'];
            $stock       = $_POST['stock'];

            if (!empty($_FILES['foto']['name'])) {
                $nombreLimpio = str_replace(' ', '_', basename($_FILES['foto']['name']));
                $ruta = "photo/" . $nombreLimpio;
                move_uploaded_file($_FILES['foto']['tmp_name'], $ruta);
                $foto = $ruta;
            } else {
                $foto = $_POST['foto_actual'];
            }

            $this->productomodel->updateProducto(
                $idProducto,
                $nombre,
                $descripcion,
                $PrecioUni,
                $foto,
                $idCategoria,
                $idMarca,
                $stock
            );
        }
    }

    // FORMULARIO ELIMINAR (BUSCAR PRODUCTO)
    public function deleteProductoForm() {
        if (isset($_GET['buscar']) && $_GET['buscar'] !== "") {
            return $this->productomodel->buscarProducto($_GET['buscar']);
        }
        return [];
    }

    // ELIMINAR PRODUCTO
    public function deleteProducto($idProducto) {
        return $this->productomodel->deleteProductoById($idProducto);
    }
}