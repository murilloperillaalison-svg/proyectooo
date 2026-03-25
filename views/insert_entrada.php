<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Entrada</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>
<body>

<h2>Nueva Entrada</h2>

<form action="index.php?action=insertentrada" method="POST">

    <label>Fecha</label>
    <input type="date" name="fecha" required>

    <label>Cantidad</label>
    <input type="number" name="cantEntrada" required>

    <label>Producto</label>
    <select name="idProducto" required>
        <?php foreach ($productos as $p): ?>
            <option value="<?= $p['idProducto'] ?>">
                <?= $p['nombre'] ?>
            </option>
        <?php endforeach; ?>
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

    <button type="submit">Guardar Entrada</button>
</form>

 
    <a href="index.php?action=admin">
    <button type="button">Volver al Dashboard</button>
</a>

</body>
</html>
