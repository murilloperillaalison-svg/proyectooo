<?php

require_once 'config/database.php';
require_once 'model/usermodel.php';

class usercontroller {

    private $db;
    private $usermodel;

    public function __construct() {
        $database = new database();
        $this->db = $database->getConnection();
        $this->usermodel = new usermodel($this->db);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /* ==============================
       OBTENER USUARIOS
    ============================== */
    public function getUsuarios() {
        return $this->usermodel->getUsuarios();
    }

    public function getCargos() {
        return $this->usermodel->getCargos();
    }

    /* ==============================
       INSERTAR USUARIO
    ============================== */
    public function insertuser() {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $NombreCompleto = trim($_POST['NombreCompleto']);
            $correo         = trim($_POST['correo']);
            $telefono       = trim($_POST['telefono']);
            $direccion      = trim($_POST['direccion']);
            $pass           = $_POST['pass'];
            $idTipoDocum    = $_POST['idTipoDocum'];
            $numDocum       = trim($_POST['numDocum']);
            $idCargo        = $_POST['idCargo'];

            $resultado = $this->usermodel->insertuser(
                $NombreCompleto,
                $correo,
                $telefono,
                $direccion,
                $pass,
                $idTipoDocum,
                $idCargo,
                $numDocum
            );

            if ($resultado === "duplicado") {
                header("Location: index.php?action=insertuser&msg=duplicado");
                exit();
            }

            if ($resultado === "error") {
                header("Location: index.php?action=insertuser&msg=error");
                exit();
            }

            header("Location: index.php?action=insertuser&msg=ok");
            exit();
        }
    }

    /* ==============================
       LOGIN SEGURO
    ============================== */
    public function login() {

    header('Content-Type: application/json');

    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        echo json_encode([
            "success" => false,
            "message" => "Datos inválidos"
        ]);
        exit();
    }

    $correo = trim($data['correo'] ?? '');
    $pass   = $data['password'] ?? '';

    if (empty($correo) || empty($pass)) {
        echo json_encode([
            "success" => false,
            "message" => "Campos obligatorios"
        ]);
        exit();
    }

    $usuario = $this->usermodel->login($correo, $pass);

    if (!$usuario) {
        echo json_encode([
            "success" => false,
            "message" => "Correo o contraseña incorrectos"
        ]);
        exit();
    }

    if ($usuario['idCargo'] != 2) {
        echo json_encode([
            "success" => false,
            "message" => "No tienes permisos de administrador"
        ]);
        exit();
    }

    session_regenerate_id(true);

    $_SESSION['admin']   = $usuario['NombreCompleto'];
    $_SESSION['idCargo'] = $usuario['idCargo'];
    $_SESSION['numDocum'] = $usuario['numDocum'];

    echo json_encode([
        "success" => true,
        "usuario" => [
            "id"     => $usuario['numDocum'],
            "nombre" => $usuario['NombreCompleto'],
            "correo" => $usuario['correo'],
            "rol"    => $usuario['idCargo']
        ]
    ]);
    exit();
}



    /* ==============================
       PROTEGER DASHBOARD
    ============================== */
    public function verificarSesion() {

        if (!isset($_SESSION['admin']) || $_SESSION['idCargo'] != 2) {
            header("Location: index.php?action=login");
            exit();
        }
    }

    /* ==============================
       LOGOUT
    ============================== */
    public function logout() {

        session_unset();
        session_destroy();

        header("Location: index.php?action=login");
        exit();
    }

    /* ==============================
       ELIMINAR USUARIO
    ============================== */
    public function deleteUser() {

    $numDocum = trim($_GET['numDocum'] ?? '');

    if (empty($numDocum)) {
        header("Location: index.php?action=listusuario");
        exit();
    }

    $resultado = $this->usermodel->deleteUserByDoc($numDocum);

    if ($resultado === "foreign_error") {
        header("Location: index.php?action=listusuario&msg=foreign_error");
        exit();
    }

    if ($resultado === false) {
        header("Location: index.php?action=listusuario&msg=error");
        exit();
    }

    header("Location: index.php?action=listusuario&msg=eliminado");
    exit();
}

    /* ==============================
       LISTAR USUARIOS
    ============================== */
    public function listUser() {

        if (isset($_GET['buscar']) && $_GET['buscar'] !== "") {
            return $this->usermodel->buscarUsuario($_GET['buscar']);
        }

        return $this->usermodel->getuser();
    }

    /* ==============================
       EDITAR USUARIO
    ============================== */
    public function editUserForm($numDocum) {
        return $this->usermodel->getUserById($numDocum);
    }

    /* ==============================
       ACTUALIZAR USUARIO
    ============================== */
    public function updateUser() {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $numDocumActual = $_POST['numDocumActual'];
            $numDocumNuevo  = $_POST['numDocum'];

            $NombreCompleto = trim($_POST['NombreCompleto']);
            $correo         = trim($_POST['correo']);
            $telefono       = trim($_POST['telefono']);
            $direccion      = trim($_POST['direccion']);
            $idTipoDocum    = $_POST['idTipoDocum'];
            $idCargo        = $_POST['idCargo'];

            $this->usermodel->updateUser(
                $NombreCompleto,
                $correo,
                $telefono,
                $direccion,
                $idTipoDocum,
                $idCargo,
                $numDocumActual,
                $numDocumNuevo
            );

           header("Location: index.php?action=listusuario&msg=actualizado");
            exit();
        }
    }

    public function getTiposDocumento() {
        return $this->usermodel->getTipoDocumento();
    }
}
