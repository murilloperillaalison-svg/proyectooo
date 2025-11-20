<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Producto</title>
    <link rel="stylesheet" href="css/insert_user.css">
</head>
<body>

<h2>Insertar Nuevo Producto</h2>

<form action="index.php?action=insertproducto" method="POST" enctype="multipart/form-data">

    <label>Nombre</label>
    <input type="text" name="nombre" required>

    <label>Descripción</label>
    <input type="text" name="descripcion">

    <label>Cantidad de Producto</label>
    <input type="number" name="cantProducto" required>

    <label>Precio Unitario</label>
    <input type="number" name="PrecioUni" required>

    <label>Foto</label>
    <input type="file" name="foto">

    <label>ID Categoría</label>
    <input type="number" name="idCategoria">

    <label>ID Marca</label>
    <input type="number" name="idMarca">

    <label>Stock</label>
    <input type="number" name="stock" required>

    <button type="submit">Guardar Producto</button>
</form>

<form action="index.php?action=dashboard" method="post">
    <button type="submit">Volver al Dashboard</button>
</form>

</body>
</html>
