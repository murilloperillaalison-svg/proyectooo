<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Categorías</title>
    <link rel="stylesheet" href="css/estilo_tablas.css">
</head>
<body>

<h2>Lista de Categorías</h2>

<a href="index.php?action=insertcategoria">+ Nueva Categoría</a>
<br><br>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Categoría</th>
    </tr>

    <?php if (!empty($categorias)): ?>
        <?php foreach ($categorias as $cat): ?>
            <tr>
                <td><?= $cat['idCategoria'] ?></td>
                <td><?= $cat['categoria'] ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="2">No hay categorías registradas</td></tr>
    <?php endif; ?>
</table>

<form action="index.php?action=dashboard" method="get">
    <button type="submit">Volver</button>
</form>

</body>
</html>
