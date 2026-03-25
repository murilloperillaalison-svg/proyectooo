<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle Factura</title>
    <link rel="stylesheet" href="estilos/estilo_tablas.css">
    <link rel="stylesheet" href="estilos/ui-general.css">
</head>
<body>

<h2>Detalle de la Factura #<?= $_GET['idFactura'] ?></h2>

<div class="section-actions-top">
    <button class="btn-ui btn-new"
        onclick="location.href='index.php?action=insertdetallefactura&idFactura=<?= $_GET['idFactura'] ?>'">
        Agregar producto
    </button>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Subtotal</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($detalles as $d): ?>
    <tr>
        <td><?= $d['idDetalleFactura'] ?></td>
        <td><?= $d['nombreProducto'] ?></td>
        <td><?= $d['cantidadProduc'] ?></td>
        <td><?= $d['precioUni'] ?></td>
        <td><?= $d['subTotal'] ?></td>
        <td>
            <a href="index.php?action=deletedetallefactura&idDetalleFactura=<?= $d['idDetalleFactura'] ?>&idFactura=<?= $_GET['idFactura'] ?>"
               class="btn-ui btn-delete"
               onclick="return confirm('¿Eliminar detalle?')">
               Eliminar
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<br>

<div class="section-actions-bottom">
    <a href="index.php?action=listfactura" class="btn-dashboard">
        Volver a facturas
    </a>
</div>

</body>
</html>