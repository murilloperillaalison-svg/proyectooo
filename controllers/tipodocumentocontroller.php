<?php

require_once 'model/tipodocumentomodel.php';
require_once 'config/database.php';

class tipodocumentocontroller {

    private $db;
    private $model;

    public function __construct() {
        $database = new database();
        $this->db = $database->getConnection();
        $this->model = new tipodocumentomodel($this->db);
    }

    // INSERTAR
public function insertTipDocum() {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $tipoDocum = trim($_POST['tipoDocum']);

        if (empty($tipoDocum)) {
            header("Location: index.php?action=formtipodoc&msg=error");
            exit();
        }

        $resultado = $this->model->insertTipoDocumento($tipoDocum);

        if ($resultado) {
            header("Location: index.php?action=listtipodoc&msg=ok");
            exit();
        } else {
            header("Location: index.php?action=formtipodoc&msg=error");
            exit();
        }
    }

    header("Location: index.php?action=listtipodoc");
    exit();
}

    // LISTAR
    public function listTipDocum() {
        return $this->model->getTiposDocumento();
    }

    // OBTENER POR ID (FORM EDITAR)
    public function editTipDocumForm($id) {
        return $this->model->getTipoDocumentoById($id);
    }

    // ACTUALIZAR
    public function updateTipDocum() {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = $_POST['idTipoDocum'];
            $tipoDocum = trim($_POST['tipoDocum']);

            $this->model->updateTipoDocumento($id, $tipoDocum);

            header("Location: index.php?action=listtipodoc&msg=actualizado");
            exit();
        }
    }

   // ELIMINAR
public function deleteTipDocum() {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $id = $_POST['idTipoDocum'];

        $resultado = $this->model->deleteTipoDocumento($id);

        if ($resultado === "foreign_error") {
            header("Location: index.php?action=listtipodoc&msg=foreign_error");
            exit();
        }

        if ($resultado === false) {
            header("Location: index.php?action=listtipodoc&msg=error");
            exit();
        }

        header("Location: index.php?action=listtipodoc&msg=eliminado");
        exit();
    }

    header("Location: index.php?action=listtipodoc");
    exit();
}

}
