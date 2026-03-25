<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Pedido</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>
<body>

<form action="index.php?action=updatepedido" method="POST">
    <h2>Editar Pedido</h2>

    <input type="hidden" name="idPedido" value="<?= $pedido['idPedido'] ?>">

    <label>Fecha</label>
    <input type="date" name="fecha" value="<?= $pedido['fecha'] ?>" required>


    <label>Cantidad</label>
    <input type="number" name="cantidad" value="<?= $pedido['cantidad'] ?>" required>

    <label>Estado</label>
   <select name="idEstado" required>
    <option value="1" <?= $pedido['idEstado']==1?'selected':'' ?>>Pendiente</option>
    <option value="2" <?= $pedido['idEstado']==2?'selected':'' ?>>En proceso</option>
    <option value="3" <?= $pedido['idEstado']==3?'selected':'' ?>>En camino</option>
    <option value="4" <?= $pedido['idEstado']==4?'selected':'' ?>>Entregado</option>
    <option value="5" <?= $pedido['idEstado']==5?'selected':'' ?>>Devuelto</option>
    <option value="6" <?= $pedido['idEstado']==6?'selected':'' ?>>Cancelado</option>
</select>


    <label>Documento Usuario</label>
    <input type="number" name="numDocum" value="<?= $pedido['numDocum'] ?>" required>

    <button type="submit">Actualizar</button>
</form>

<a href="index.php?action=listpedido">
    <button type="button">Volver a la lista</button>
</a>

</body>
</html>
