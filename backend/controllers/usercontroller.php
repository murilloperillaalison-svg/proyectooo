<?php

require_once 'config/database.php';
require_once 'model/usermodel.php';

class usercontroller {
    private $db;
    private $usermodel;

    public function __construct() 
    {
        $database = new database();
        $this->db = $database->getConnection();
        $this->usermodel = new usermodel($this->db);
    }

    // Insertar usuario
    public function insertuser() 
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $NombreCompleto = $_POST['NombreCompleto'];
            $correo = $_POST['correo'];
            $telefono = $_POST['telefono'];
            $direccion = $_POST['direccion'];
            $pass = $_POST['pass'];
            $idTipoDocum = $_POST['idTipoDocum'];
            $numDocum = $_POST['numDocum'];

            $this->usermodel->insertuser(
                $NombreCompleto, $correo, $telefono, $direccion,
                $pass, $idTipoDocum, $numDocum
            );
        }
    }

    // Listar y buscar usuarios
    public function listUser() {

        if (isset($_GET['buscar']) && $_GET['buscar'] !== "") {
            return $this->usermodel->buscarUsuario($_GET['buscar']);
        }

        return $this->usermodel->getuser();
    }

public function deleteUser()
{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $numDocum = trim($_POST['numDocum']);

        $resultado = $this->usermodel->deleteUserByDoc($numDocum);

        if ($resultado === "foreign_error") {
            echo "<script>alert('❌ No se puede eliminar: el usuario tiene movimientos registrados.');</script>";
        } else {
            echo "<script>alert('✔ Usuario eliminado correctamente');</script>";
        }
    }

    return $this->usermodel->getuser();
}


}
