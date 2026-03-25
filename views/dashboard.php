<?php
if (!isset($_SESSION['idCargo']) || $_SESSION['idCargo'] != 2) {
    header("Location: index.php?action=login");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="estilos/Dashboard.css">

</head>

<body>

<div class="admin-container">

<!-- HEADER -->
<div class="logo-area">

<div style="display:flex; align-items:center; gap:15px;">
<img src="imag/logo.png" class="logo-img">
<h2>FERREMARÍN</h2>
</div>

<a href="index.php?action=logout" class="btn btn-danger">
<i class="bi bi-box-arrow-right"></i> Cerrar sesión
</a>

</div>


<div class="panel-box">
<span class="panel-badge">PANEL ADMIN</span>
<h3>Bienvenido al panel</h3>
<p>Selecciona una opción del menú para comenzar a gestionar tu ferretería.</p>
</div>

</div>


<!-- GRID DE TARJETAS -->
<div class="dashboard-grid" id="accordionDashboard">


<!-- USUARIO -->
<div class="menu-card">

<button class="menu-btn" data-bs-toggle="collapse" data-bs-target="#usuarioMenu">
<i class="bi bi-person-fill"></i> Usuario
</button>

<div id="usuarioMenu" class="collapse submenu" data-bs-parent="#accordionDashboard">

<form action="index.php" method="get">
<button name="action" value="insertuser">Insertar Usuario</button>
</form>

<form action="index.php" method="get">
<button name="action" value="listusuario">Ver Usuarios</button>
</form>

</div>
</div>



<!-- TIPO DOCUMENTO -->
<div class="menu-card">

<button class="menu-btn" data-bs-toggle="collapse" data-bs-target="#tipoDocMenu">
<i class="bi bi-card-text"></i> Tipo Documento
</button>

<div id="tipoDocMenu" class="collapse submenu" data-bs-parent="#accordionDashboard">

<form action="index.php" method="get">
<button name="action" value="formtipodoc">Insertar Documento</button>
</form>

<form action="index.php" method="get">
<button name="action" value="listtipodoc">Ver Tipos de documentos</button>
</form>

</div>
</div>



<!-- CARGO -->
<div class="menu-card">

<button class="menu-btn" data-bs-toggle="collapse" data-bs-target="#cargoMenu">
<i class="bi bi-briefcase-fill"></i> Cargo
</button>

<div id="cargoMenu" class="collapse submenu" data-bs-parent="#accordionDashboard">

<form action="index.php" method="get">
<button name="action" value="insertcargo">Insertar cargo</button>
</form>

<form action="index.php" method="get">
<button name="action" value="listcargo">Ver Cargos</button>
</form>

</div>
</div>



<!-- PRODUCTO -->
<div class="menu-card">

<button class="menu-btn" data-bs-toggle="collapse" data-bs-target="#productoMenu">
<i class="bi bi-box-seam"></i> Producto
</button>

<div id="productoMenu" class="collapse submenu" data-bs-parent="#accordionDashboard">

<form action="index.php" method="get">
<button name="action" value="insertproducto">Insertar Producto</button>
</form>

<form action="index.php" method="get">
<button name="action" value="listproducto">Ver Productos</button>
</form>

</div>
</div>



<!-- CATEGORIA -->
<div class="menu-card">

<button class="menu-btn" data-bs-toggle="collapse" data-bs-target="#categoriaMenu">
<i class="bi bi-tags-fill"></i> Categoría
</button>

<div id="categoriaMenu" class="collapse submenu" data-bs-parent="#accordionDashboard">

<form action="index.php" method="get">
<button name="action" value="insertcategoria">Insertar Categoria</button>
</form>

<form action="index.php" method="get">
<button name="action" value="listcategoria">Ver Categorias</button>
</form>

</div>
</div>



<!-- MARCA -->
<div class="menu-card">

<button class="menu-btn" data-bs-toggle="collapse" data-bs-target="#marcaMenu">
<i class="bi bi-award-fill"></i> Marca
</button>

<div id="marcaMenu" class="collapse submenu" data-bs-parent="#accordionDashboard">

<form action="index.php" method="get">
<button name="action" value="insertmarca">Insertar Marcas</button>
</form>

<form action="index.php" method="get">
<button name="action" value="listmarca">Ver Marcas</button>
</form>

</div>
</div>



<!-- PEDIDO -->
<div class="menu-card">

<button class="menu-btn" data-bs-toggle="collapse" data-bs-target="#pedidoMenu">
<i class="bi bi-receipt"></i> Pedido
</button>

<div id="pedidoMenu" class="collapse submenu" data-bs-parent="#accordionDashboard">

<form action="index.php" method="get">
<button name="action" value="insertpedido">Insertar Pedido</button>
</form>

<form action="index.php" method="get">
<button name="action" value="listpedido">Ver Pedidos</button>
</form>

</div>
</div>



<!-- ENTRADA -->
<div class="menu-card">

<button class="menu-btn" data-bs-toggle="collapse" data-bs-target="#entradaMenu">
<i class="bi bi-box-arrow-in-down"></i> Entrada
</button>

<div id="entradaMenu" class="collapse submenu" data-bs-parent="#accordionDashboard">

<form action="index.php" method="get">
<button name="action" value="formentrada">Registrar Entrada</button>
</form>

<form action="index.php" method="get">
<button name="action" value="listentrada">Ver Entradas</button>
</form>

</div>
</div>



<!-- FACTURA -->
<div class="menu-card">

<button class="menu-btn" data-bs-toggle="collapse" data-bs-target="#facturaMenu">
<i class="bi bi-receipt-cutoff"></i> Factura
</button>

<div id="facturaMenu" class="collapse submenu" data-bs-parent="#accordionDashboard">

<form action="index.php" method="get">
<button name="action" value="formfactura">Insertar Factura</button>
</form>

<form action="index.php" method="get">
<button name="action" value="listfactura">Ver Facturas</button>
</form>

</div>
</div>


</div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
