<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto al Pedido</title>
    <link rel="stylesheet" href="estilos/categoria.css">
</head>
<body>

<h2>Agregar Producto al Pedido #<?= $idPedido ?></h2>

<form action="index.php?action=insertpedidoproducto" method="POST">

    <input type="hidden" name="idPedido" value="<?= $idPedido ?>">

    <label>Producto</label>
    <select name="idProducto" required>
        <option value="">Seleccione producto</option>
        <?php foreach ($productos as $p): ?>
            <option value="<?= $p['idProducto'] ?>">
                <?= $p['nombre'] ?> - $<?= $p['PrecioUni'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Agregar</button>
</form>
    <form action="index.php" method="GET">
    <input type="hidden" name="action" value="listpedidoproducto">
    <input type="hidden" name="idPedido" value="<?= $idPedido ?>">
    <button type="submit">Ver productos del pedido</button>
</form> 
    <form action="index.php" method="GET">
    <input type="hidden" name="action" value="admin">
    <button type="submit">Volver al Dashboard</button>
</form>

</body>
</html>
