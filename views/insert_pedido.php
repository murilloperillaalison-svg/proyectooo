<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Pedido</title>
    <link rel="stylesheet" href="estilos/categoria.css">
</head>
<body>

<h2>Insertar Pedido</h2>

<form action="index.php?action=insertpedido" method="POST">

    <label>Fecha</label>
    <input type="date" name="fecha" required>

  
    <label>Cantidad</label>
    <input type="number" name="cantidad" required>

    <label>Estado del Pedido</label>
    <select name="idEstado" required>
        <option value="">Seleccione estado</option>
        <option value="1">Pendiente</option>
        <option value="2">En proceso</option>
        <option value="3">En camino</option>
        <option value="4">Entregado</option>
         <option value="5">Devuelto</option>
          <option value="6">Cancelado</option>
    </select>

   <label>Documento Usuario</label>
    <select name="numDocum" required>
    <option value="">Seleccione un usuario</option>
    <?php foreach ($usuarios as $u): ?>
        <option value="<?= $u['numDocum'] ?>">
            <?= $u['numDocum'] ?> - <?= $u['NombreCompleto'] ?>
        </option>
    <?php endforeach; ?>
</select>


    <button type="submit">Guardar</button>
</form>

 
    <a href="index.php?action=admin">
    <button type="button">Volver al Dashboard</button>
</a>

</body>
</html>
