<?php
require_once './controllers/usercontroller.php';
require_once './controllers/tipdocumcontroller.php';
require_once './controllers/productocontroller.php';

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

case 'listproducto':
    $productos = $productController->listProductos();
    include 'views/list_producto.php';
    break;

}