<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Producto</title>
    <link rel="stylesheet" href="css/estilo_tablas.css">
</head>
<body>

<h1>Eliminar Producto</h1>

<h3>Eliminar por Código del Producto</h3>

<form method="POST" action="index.php?action=deleteproducto">
    <label>Ingrese el código del producto:</label>
    <input type="text" name="codigoProducto" placeholder="Ej: P001" required>
    <button type="submit">Eliminar</button>
</form>

<br><br>

<h2>Listado de Productos</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Código</th>
        <th>Nombre</th>
        <th>Categoría</th>
        <th>Precio</th>
        <th>Cantidad</th>
    </tr>

    <?php foreach ($productos as $producto): ?>
    <tr>
        <td><?= $producto['idProducto'] ?></td>
        <td><?= $producto['codigo'] ?></td>
        <td><?= $producto['nombre'] ?></td>
        <td><?= $producto['categoria'] ?></td>
        <td><?= $producto['precio'] ?></td>
        <td><?= $producto['cantidad'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>

form action="index.php">
    <button type="submit">Volver</button>
</form>

</body>
</html>
