<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>
<body>

<form action="index.php?action=updateproducto" method="POST" enctype="multipart/form-data">

    <h2>Editar Producto</h2>

    <input type="hidden" name="idProducto" value="<?= $producto['idProducto'] ?>">
    <input type="hidden" name="foto_actual" value="<?= $producto['foto'] ?>">

    <label>Nombre</label>
    <input type="text" name="nombre" value="<?= $producto['nombre'] ?>" required>

    <label>Descripción</label>
    <input type="text" name="descripcion" value="<?= $producto['descripcion'] ?>" required>

    <label>Precio Unitario</label>
    <input type="number" step="0.01" name="PrecioUni" value="<?= $producto['PrecioUni'] ?>" required>

   <label>Foto</label>
<input type="file" name="foto" accept="image/*">

    <label>ID Categoría</label>
    <input type="number" name="idCategoria" value="<?= $producto['idCategoria'] ?>" required>

    <label>ID Marca</label>
    <input type="number" name="idMarca" value="<?= $producto['idMarca'] ?>" required>

    <label>Stock</label>
    <input type="number" name="stock" value="<?= $producto['stock'] ?>" required>

    <button type="submit">Actualizar</button>
</form>

<a href="index.php?action=listproducto">
    <button type="button">Volver a la lista</button>
</a>

</body>
</html>