<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Productos</title>
     <link rel="stylesheet" href="css/estilo_tablas.css">  
</head>
<body>

<h2>Lista de Productos</h2>

<!-- FORMULARIO DE BUSQUEDA -->
<h3>Buscar producto por nombre</h3>

<form method="GET" action="index.php">
    <input type="hidden" name="action" value="listproducto">

    <label>Nombre:</label>
    <input type="text" name="buscar" 
        value="<?= isset($_GET['buscar']) ? $_GET['buscar'] : '' ?>">

    <button type="submit">Buscar</button>
</form>

<br>

<!-- TABLA DE RESULTADOS -->
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Foto</th>
        <th>Categoría</th>
        <th>Marca</th>
        <th>Stock</th>
    </tr>

    <?php foreach ($productos as $p): ?>
        <tr>
            <td><?= $p['idProducto'] ?></td>
            <td><?= $p['nombre'] ?></td>
            <td><?= $p['descripcion'] ?></td>
            <td><?= $p['cantProducto'] ?></td>
            <td><?= $p['PrecioUni'] ?></td>
            <td>
                <?php if ($p['foto']): ?>
                    <img src="<?= $p['foto'] ?>" width="60">
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td><?= $p['idCategoria'] ?></td>
            <td><?= $p['idMarca'] ?></td>
            <td><?= $p['stock'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<form action="index.php?action=dashboard" method="post">
    <button type="submit">Volver al Dashboard</button>
</form>

</body>
</html>

