<?php
require_once './controllers/usercontroller.php';
require_once './controllers/tipdocumcontroller.php';
require_once './controllers/productocontroller.php';
require_once './controllers/categoriacontroller.php';
require_once './controllers/cargocontroller.php';


$cargoController = new cargocontroller();
$categoriaController = new categoriacontroller();
$productController = new productocontroller();
$userController = new usercontroller();
$tipdocumController = new tipdocumcontroller();


$action = $_GET['action'] ?? 'dashboard';
// echo "Action: " . $action . "<br>";ed

switch ($action) {
    case 'insertuser':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userController->insertuser();
            include 'views/dashboard.php';
        }else {
            $docums = $tipdocumController->listTipDocum();
            include 'views/insert_user.php';
        }
        break;

    case 'dashboard':
    default:
        include 'views/dashboard.php';
        break;

        case 'insertproducto':
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $productController->insertProducto();
        include 'views/dashboard.php';
    } else {
        include 'views/insert_producto.php';
    }
    
    break;

    case 'insertcategoria':
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $categoriaController->insertCategoria();
        $categorias = $categoriaController->listCategorias();
        include 'views/list_categoria.php';
    } else {
        include 'views/insert_categoria.php';
    }
    break;

case 'listcategoria':
    $categorias = $categoriaController->listCategorias();
    include 'views/list_categoria.php';
    break;

    case 'listproducto':
    $productos = $productController->listProductos();
    include 'views/list_producto.php';
    break;

    case 'listusuario':
    $usuarios = $userController->listUser();
    include 'views/list_usuario.php';
    break;

    case 'searchusuario':
    // obtener lista de tipos de documento para el select
    $docums = $tipdocumController->listTipDocum();

    // obtener resultados (el método maneja "todos si no hay criterios")
    $usuarios = $userController->searchUserCriteria();

    include 'views/search_user.php';
    break;


case 'deleteusuario':
    $usuarios = $userController->deleteUser();
    include 'views/delete_usuario.php';
    break;




case 'insertcargo':
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $cargoController->insertCargo();
        include 'views/dashboard.php';
    } else {
        include 'views/insert_cargo.php';
    }
    break;

case 'listcargo':
    $cargos = $cargoController->listCargos();
    include 'views/list_cargo.php';
    break;

}
