<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos del Pedido</title>
    <link rel="stylesheet" href="estilos/estilo_tablas.css">
     <link rel="stylesheet" href="estilos/ui-general.css">
</head>
<body>

<h2>Productos del Pedido #<?= $idPedido ?></h2>

<a href="index.php?action=addproductopedido&idPedido=<?= $idPedido ?>"
   class="btn-view">
    Agregar producto
</a>

<br><br>

<?php if (!empty($productosPedido)): ?>
<table>
    <tr>
        <th>Producto</th>
        <th>Precio</th>
        <th>Acción</th>
    </tr>

    <?php foreach ($productosPedido as $pp): ?>
        <tr>
            <td><?= $pp['nombre'] ?></td>
            <td>$<?= $pp['PrecioUni'] ?></td>
            <td>
                <a href="index.php?action=deletepedidoproducto&id=<?= $pp['idPedidoProducto'] ?>&idPedido=<?= $idPedido ?>"
   class="btn-delete"
   onclick="return confirm('¿Eliminar producto del pedido?')">
   Eliminar
</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php else: ?>
    <p>No hay productos en este pedido.</p>
<?php endif; ?>

<br>

  <form action="index.php" method="GET">
    <input type="hidden" name="action" value="admin">
    
</form>
<div class="section-actions-bottom">
        <a href="index.php?action=admin" class="btn-dashboard">
            Volver al Dashboard
        </a>
    </div>
</body>
</html>
