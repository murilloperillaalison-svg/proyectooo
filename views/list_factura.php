<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Facturas</title>
    <link rel="stylesheet" href="estilos/estilo_tablas.css">
    <link rel="stylesheet" href="estilos/ui-general.css">

</head>
<body>
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'guardado'): ?>
    <p style="color:green;">✅ Factura guardada correctamente</p>
<?php endif; ?>
<h2>Listado de Facturas</h2>

<!-- BOTÓN NUEVA FACTURA -->

<div class="section-actions-top">
        <button class="btn-ui btn-new" onclick="location.href='index.php?action=insertfactura'">
        + Nueva Factura
        </button>
    </div>

<table>
    <tr>
        <th>ID</th>
        <th>Fecha</th>
        <th>Hora</th>
        <th>Total</th>
        <th>Documento</th>
        <th>Cliente</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($facturas as $f): ?>
        <tr>
            <td><?= $f['idFactura'] ?></td>
            <td><?= $f['fecha'] ?></td>
            <td><?= $f['hora'] ?></td>
            <td><?= $f['total'] ?></td>
            <td><?= $f['numDocum'] ?></td>
            <td><?= $f['NombreCompleto'] ?></td>
            <td>

    <a href="index.php?action=deletefactura&idFactura=<?= $f['idFactura'] ?>"
       class="btn btn-delete"
       onclick="return confirm('¿Eliminar factura?')">
       Eliminar
    </a>

    <a href="index.php?action=listdetallefactura&idFactura=<?= $f['idFactura'] ?>"
       class="btn btn-view">
       Ver Detalle
    </a>

    <a href="index.php?action=generarpdf&idFactura=<?= $f['idFactura'] ?>"
       target="_blank"
       class="btn btn-edit">
       Descargar PDF
    </a>

</td>
        </tr>
    <?php endforeach; ?>
</table>

<br>

 
    <div class="section-actions-bottom">
        <a href="index.php?action=admin" class="btn-dashboard">
            Volver al Dashboard
        </a>
    </div>
</body>
</html>
