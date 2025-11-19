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

            
        
            $this->usermodel->insertuser($NombreCompleto, $correo, $telefono, $direccion,
    $pass, $idTipoDocum, $numDocum);

        }
    }
}