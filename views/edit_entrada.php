<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Entrada</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>
<body>

<h2>Editar Entrada</h2>

<form action="index.php?action=updateentrada" method="POST">

    <input type="hidden" name="idEntrada" value="<?= $data['entrada']['idEntrada'] ?>">

    <label>Fecha</label>
    <input type="date" name="fecha" value="<?= $data['entrada']['fecha'] ?>" required>

    <label>Cantidad</label>
    <input type="number" name="cantEntrada" value="<?= $data['entrada']['cantEntrada'] ?>" required>

    <label>Producto</label>
    <select name="idProducto" required>
        <?php foreach ($data['productos'] as $p): ?>
            <option value="<?= $p['idProducto'] ?>"
                <?= $p['idProducto'] == $data['entrada']['idProducto'] ? 'selected' : '' ?>>
                <?= $p['nombre'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Usuario</label>
    <select name="numDocum" required>
        <?php foreach ($data['usuarios'] as $u): ?>
            <option value="<?= $u['numDocum'] ?>"
                <?= $u['numDocum'] == $data['entrada']['numDocum'] ? 'selected' : '' ?>>
                <?= $u['NombreCompleto'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Actualizar</button>
</form>

<form action="index.php" method="GET">
    <input type="hidden" name="action" value="listentrada">
    <button type="submit" class="btn-view">Volver a la lista</button>
</form>

</body>
</html>
