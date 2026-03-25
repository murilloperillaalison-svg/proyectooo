<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
date_default_timezone_set('America/Bogota');

require_once './controllers/usercontroller.php';
require_once './controllers/productocontroller.php';
require_once './controllers/categoriacontroller.php';
require_once './controllers/cargocontroller.php';
require_once './controllers/marcacontroller.php';
require_once './controllers/pedidocontroller.php';
require_once './controllers/pedidoproductocontroller.php';
require_once './controllers/tipodocumentocontroller.php';
require_once './controllers/entradacontroller.php';
require_once './controllers/facturacontroller.php';
require_once './controllers/detallefacturacontroller.php';

$userController           = new usercontroller();
$productController        = new productocontroller();
$categoriaController      = new categoriacontroller();
$cargoController          = new cargocontroller();
$marcaController          = new marcacontroller();
$pedidoController         = new pedidocontroller();
$pedidoProductoController = new pedidoproductocontroller();
$tipoController           = new tipodocumentocontroller();
$entradaController        = new entradacontroller();
$facturaController        = new facturacontroller();
$detalleFacturaController = new detallefacturacontroller();

$action = $_GET['action'] ?? 'home';

function requireRole($role) {
    if (!isset($_SESSION['idCargo'])) {
        header("Location: index.php?action=login");
        exit;
    }
    if ($role === 'any') return;
    if ($role === 'admin' && $_SESSION['idCargo'] != 2) {
        header("Location: index.php?action=login");
        exit;
    }
    if ($role === 'cliente' && $_SESSION['idCargo'] != 1) {
        header("Location: index.php?action=login");
        exit;
    }
}

switch ($action) {

    case 'home':
        include 'paginas/home.php';
    break;

    case 'carrito':
        include 'paginas/carrito.php';
    break;

    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userController->login();
            exit;
        }
        include 'paginas/login.php';
    break;

    case 'logout':
        session_destroy();
        header("Location: index.php?action=home");
        exit;
    break;

    case 'procesarCompra':
        $facturaController->procesarCompra();
        exit;
    break;

    case 'registro':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userController->insertuser();
            exit;
        }
        include 'paginas/Registro.php';
    break;

    case 'recuperar':
        include 'paginas/recuperar-password.php';
    break;

    case 'restablecer':
        include 'paginas/restablecer.php';
    break;

    /* ================= DASHBOARD ================= */
    case 'admin':
        requireRole('admin');
        include 'views/dashboard.php';
    break;

    case 'dashboard':
        requireRole('cliente');
        include 'views/dashboard.php';
    break;

    /* ================= USUARIO ================= */
    case 'insertuser':
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userController->insertuser();
            exit;
        }
        $docums = $userController->getTiposDocumento();
        $cargos = $userController->getCargos();
        include __DIR__ . '/views/insert_user.php';
    break;

    case 'listusuario':
        requireRole('admin');
        $usuarios = $userController->listUser();
        include 'views/list_usuario.php';
    break;

    case 'edituser':
        requireRole('admin');
        if (!isset($_GET['numDocum'])) {
            header("Location: index.php?action=listusuario");
            exit;
        }
        $numDocum = $_GET['numDocum'];
        $usuario  = $userController->editUserForm($numDocum);
        $docums   = $userController->getTiposDocumento();
        $cargos   = $userController->getCargos();
        include 'views/edit_usuario.php';
    break;

    case 'updateuser':
        requireRole('admin');
        $userController->updateUser();
    break;

    case 'deleteusuario':
        requireRole('admin');
        $userController->deleteUser();
    break;

    /* ================= TIPO DOCUMENTO ================= */
    case 'formtipodoc':
        requireRole('admin');
        include 'views/insert_tipo_documento.php';
    break;

    case 'inserttipodoc':
        requireRole('admin');
        $tipoController->insertTipDocum();
    break;

    case 'listtipodoc':
        requireRole('admin');
        $tipos = $tipoController->listTipDocum();
        include 'views/list_tipo_documento.php';
    break;

    case 'edittipodoc':
        requireRole('admin');
        if (!isset($_GET['id'])) {
            header("Location: index.php?action=listtipodoc");
            exit();
        }
        $id   = $_GET['id'];
        $tipo = $tipoController->editTipDocumForm($id);
        include 'views/edit_tipo_documento.php';
    break;

    case 'updatetipodoc':
        requireRole('admin');
        $tipoController->updateTipDocum();
    break;

    case 'deletetipodoc':
        requireRole('admin');
        $tipoController->deleteTipDocum();
    break;

    /* ================= CARGO ================= */
    case 'insertcargo':
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cargoController->insertCargo();
            header("Location: index.php?action=listcargo");
            exit();
        }
        include 'views/insert_cargo.php';
    break;

    case 'listcargo':
        requireRole('admin');
        $cargos = $cargoController->listCargos();
        include 'views/list_cargo.php';
    break;

    case 'editcargo':
        requireRole('admin');
        if (isset($_GET['idCargo'])) {
            $cargo = $cargoController->editCargoForm($_GET['idCargo']);
            include 'views/edit_cargo.php';
        } else {
            header("Location: index.php?action=listcargo");
            exit();
        }
    break;

    case 'updatecargo':
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cargoController->updateCargo();
            header("Location: index.php?action=listcargo&msg=actualizado");
            exit();
        }
    break;

    case 'deletecargo':
        requireRole('admin');
        if (isset($_GET['idCargo'])) {
            $cargoController->deleteCargo();
        }
        header("Location: index.php?action=listcargo&msg=eliminado");
        exit();
    break;

    /* ================= PRODUCTO ================= */
    case 'insertproducto':
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productController->insertProducto();
            header("Location: index.php?action=listproducto");
            exit();
        }
        include 'views/insert_producto.php';
    break;

    case 'listproducto':
        requireRole('admin');
        $productos = $productController->listProductos();
        include 'views/list_producto.php';
    break;

    case 'editproducto':
        requireRole('admin');
        if (!isset($_GET['idProducto'])) {
            header("Location: index.php?action=listproducto");
            exit();
        }
        $idProducto = $_GET['idProducto'];
        $producto   = $productController->editProductoForm($idProducto);
        include 'views/edit_producto.php';
    break;

    case 'updateproducto':
        requireRole('admin');
        $productController->updateProducto();
        header("Location: index.php?action=listproducto");
        exit();
    break;

    case 'deleteproducto':
        requireRole('admin');
        if (isset($_GET['idProducto'])) {
            $resultado = $productController->deleteProducto($_GET['idProducto']);
            if ($resultado === "foreign_error") {
                header("Location: index.php?action=listproducto&msg=foreign_error");
                exit();
            }
            if ($resultado === false) {
                header("Location: index.php?action=listproducto&msg=error");
                exit();
            }
            header("Location: index.php?action=listproducto&msg=eliminado");
            exit();
        }
        header("Location: index.php?action=listproducto");
        exit();
    break;

    /* ================= CATEGORIA ================= */
    case 'insertcategoria':
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categoriaController->insertCategoria();
            header("Location: index.php?action=listcategoria");
            exit();
        }
        include 'views/insert_categoria.php';
    break;

    case 'listcategoria':
        requireRole('admin');
        $categorias = $categoriaController->listCategorias();
        include 'views/list_categoria.php';
    break;

    case 'editcategoria':
        requireRole('admin');
        if (isset($_GET['idCategoria'])) {
            $idCategoria = $_GET['idCategoria'];
            $categoria   = $categoriaController->editCategoriaForm($idCategoria);
            include 'views/edit_categoria.php';
        }
    break;

    case 'updatecategoria':
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categoriaController->updateCategoria();
            header("Location: index.php?action=listcategoria");
            exit();
        }
    break;

    case 'deletecategoria':
        requireRole('admin');
        if (isset($_GET['idCategoria'])) {
            $categoriaController->deleteCategoria($_GET['idCategoria']);
        }
        header("Location: index.php?action=listcategoria");
        exit();
    break;

    /* ================= MARCA ================= */
    case 'insertmarca':
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $marcaController->insertMarca();
            header("Location: index.php?action=listmarca");
            exit();
        }
        include 'views/insert_marca.php';
    break;

    case 'listmarca':
        requireRole('admin');
        $marcas = $marcaController->listMarcas();
        include 'views/list_marca.php';
    break;

    case 'editmarca':
        requireRole('admin');
        if (!isset($_GET['idMarca'])) {
            header("Location: index.php?action=listmarca");
            exit();
        }
        $idMarca = $_GET['idMarca'];
        $marca   = $marcaController->editMarcaForm($idMarca);
        include 'views/edit_marca.php';
    break;

    case 'updatemarca':
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $marcaController->updateMarca();
        }
        header("Location: index.php?action=listmarca");
        exit();
    break;

    case 'deletemarca':
        requireRole('admin');
        if (isset($_GET['idMarca'])) {
            $resultado = $marcaController->deleteMarca($_GET['idMarca']);
            if ($resultado === "foreign_error") {
                header("Location: index.php?action=listmarca&msg=foreign_error");
                exit();
            }
            header("Location: index.php?action=listmarca&msg=eliminado");
            exit();
        }
        header("Location: index.php?action=listmarca");
        exit();
    break;

    /* ================= PEDIDO ================= */
    case 'insertpedido':
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pedidoController->insertPedido();
            header("Location: index.php?action=listpedido");
            exit();
        }
        $usuarios = $userController->getUsuarios();
        include 'views/insert_pedido.php';
    break;

    case 'listpedido':
        requireRole('admin');
        $pedidos = $pedidoController->listPedidos();
        include 'views/list_pedido.php';
    break;

    case 'editpedido':
        requireRole('admin');
        if (!isset($_GET['idPedido'])) {
            header("Location: index.php?action=listpedido");
            exit();
        }
        $pedido = $pedidoController->editPedidoForm($_GET['idPedido']);
        include 'views/edit_pedido.php';
    break;

    case 'updatepedido':
        requireRole('admin');
        $pedidoController->updatePedido();
        header("Location: index.php?action=listpedido");
        exit();
    break;

    case 'deletepedido':
        requireRole('admin');
        if (isset($_GET['idPedido'])) {
            $pedidoController->deletePedido($_GET['idPedido']);
        }
        header("Location: index.php?action=listpedido");
        exit();
    break;

    /* ================= PEDIDO PRODUCTO ================= */
    case 'insertpedidoproducto':
        requireRole('admin');
        if (!isset($_POST['idPedido'], $_POST['idProducto'])) {
            die('Faltan datos del formulario');
        }
        $pedidoProductoController->insertPedidoProducto();
        header("Location: index.php?action=listpedidoproducto&idPedido=" . $_POST['idPedido']);
        exit();
    break;

    case 'listpedidoproducto':
        requireRole('admin');
        if (!isset($_GET['idPedido'])) {
            header("Location: index.php?action=listpedido");
            exit();
        }
        $idPedido        = $_GET['idPedido'];
        $productosPedido = $pedidoProductoController->getProductosPedido($idPedido);
        include 'views/list_pedidoproducto.php';
    break;

    case 'addproductopedido':
        requireRole('admin');
        if (!isset($_GET['idPedido'])) {
            header("Location: index.php?action=listpedido");
            exit();
        }
        $idPedido  = $_GET['idPedido'];
        $productos = $pedidoProductoController->getProductos();
        include 'views/insert_pedidoproducto.php';
    break;

    case 'deletepedidoproducto':
        requireRole('admin');
        if (isset($_GET['id']) && isset($_GET['idPedido'])) {
            $pedidoProductoController->deletePedidoProducto($_GET['id']);
            header("Location: index.php?action=listpedidoproducto&idPedido=" . $_GET['idPedido']);
            exit();
        }
        header("Location: index.php?action=listpedido");
        exit();
    break;

    /* ================= ENTRADA ================= */
    
    case 'insertentrada':
         requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $entradaController->insert();
        header("Location: index.php?action=listentrada&msg=stock_actualizado");
        exit();
    }
    break;

    case 'formentrada':
        requireRole('admin');
        $data      = $entradaController->form();
        $productos = $data['productos'];
        $usuarios  = $data['usuarios'];
        include 'views/insert_entrada.php';
    break;

    case 'listentrada':
        requireRole('admin');
        $entradas = $entradaController->list();
        include 'views/list_entrada.php';
    break;

    case 'editentrada':
        requireRole('admin');
        if (!isset($_GET['id'])) {
            header("Location: index.php?action=listentrada");
            exit();
        }
        $id        = $_GET['id'];
        $data      = $entradaController->editForm($id);
        $entrada   = $data['entrada'];
        $productos = $data['productos'];
        $usuarios  = $data['usuarios'];
        include 'views/edit_entrada.php';
    break;

    case 'updateentrada':
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $entradaController->update();
            header("Location: index.php?action=listentrada");
            exit();
        }
    break;

    case 'deleteentrada':
        requireRole('admin');
        if (!isset($_GET['id'])) {
            header("Location: index.php?action=listentrada");
            exit();
        }
        $entradaController->delete($_GET['id']);
        header("Location: index.php?action=listentrada");
        exit();
    break;

    /* ================= FACTURA ================= */
    case 'insertfactura':
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $facturaController->insertFactura();
            exit();
        }
        $productos = $facturaController->getProductos();
        $usuarios  = $facturaController->getUsuarios();
        include 'views/insert_factura.php';
    break;

    case 'listfactura':
        requireRole('admin');
        $facturas = $facturaController->listFacturas();
        include 'views/list_factura.php';
    break;

    case 'editfactura':
        requireRole('admin');
        if (!isset($_GET['idFactura'])) {
            header("Location: index.php?action=listfactura");
            exit();
        }
        $factura = $facturaController->editFacturaForm($_GET['idFactura']);
        include 'views/edit_factura.php';
    break;

    case 'updatefactura':
        requireRole('admin');
        $facturaController->updateFactura();
        header("Location: index.php?action=listfactura");
        exit();
    break;

    case 'deletefactura':
        requireRole('admin');
        if (isset($_GET['idFactura'])) {
            $facturaController->deleteFactura($_GET['idFactura']);
        }
        header("Location: index.php?action=listfactura");
        exit();
    break;

    case 'formfactura':
        requireRole('admin');
        $productos = $facturaController->getProductos();
        $usuarios  = $facturaController->getUsuarios();
        include 'views/insert_factura.php';
    break;

    case 'generarpdf':
        if (isset($_GET['idFactura'])) {
            $facturaController->generarPDF((int)$_GET['idFactura']);
            exit;
        }
        header("Location: index.php");
        exit;
    break;

    /* ================= DETALLE FACTURA ================= */
    case 'listdetallefactura':
        requireRole('any');
        if (isset($_GET['idFactura'])) {
            $idFactura = $_GET['idFactura'];
            $detalles  = $detalleFacturaController->listDetalles($idFactura);
            include 'views/list_detallefactura.php';
        }
    break;

    case 'insertdetallefactura':
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $detalleFacturaController->insertDetalle();
        } else {
            $productos = $productController->listProductos();
            include 'views/insert_detallefactura.php';
        }
    break;

    case 'deletedetallefactura':
        requireRole('admin');
        if (isset($_GET['idDetalleFactura']) && isset($_GET['idFactura'])) {
            $detalleFacturaController->deleteDetalle(
                $_GET['idDetalleFactura'],
                $_GET['idFactura']
            );
        }
    break;

    case 'verFacturaCliente':
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?action=login");
            exit;
        }
        $idFactura = $_GET['idFactura'] ?? null;
        if (!$idFactura) { die("Factura no válida"); }
        $detalles = $detalleFacturaController->listDetalles($idFactura);
        require 'views/factura_cliente.php';
    break;

    case 'elegirPago':
        $facturaController->elegirPago();
        exit;
    break;

    case 'guardarMetodoPago':
        $facturaController->guardarMetodoPago();
        exit;
    break;

    case 'comprobante':
        $facturaController->comprobante();
        exit;
    break;

    case 'mifactura':
        $idFactura = $_GET['idFactura'] ?? 0;
        $detalles  = $detalleFacturaController->listDetalles($idFactura);
        include 'views/mi_factura.php';
    break;

    case 'producto':
        include 'paginas/producto.php';
    break;

    case 'nosotros':
        include 'paginas/nosotros.php';
    break;

    case 'blog':
        include 'paginas/blog.php';
    break;

    default:
        include 'paginas/home.php';
    break;

} // fin del switch