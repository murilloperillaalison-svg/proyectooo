<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Detalle Factura</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>
<body>

<h2>Agregar Producto a la Factura</h2>

<form action="index.php?action=insertdetallefactura" method="POST">

    <input type="hidden" name="idFactura" value="<?= $_GET['idFactura'] ?>">

   <label>Producto</label>
<select name="idProducto" id="productoSelect" required>
    <option value="">Seleccione un producto</option>
    <?php foreach ($productos as $p): ?>
        <option value="<?= $p['idProducto'] ?>"
                data-precio="<?= $p['PrecioUni'] ?>">
            <?= $p['nombre'] ?>
        </option>
    <?php endforeach; ?>
</select>



    <label>Cantidad</label>
    <input type="number" name="cantidadProduc" required>

    <label>Precio Unitario</label>
    <input type="number" name="precioUni" required>

    <br><br>
    <button type="submit">Agregar</button>
</form>

<br>
 
    <a href="index.php?action=admin">
    <button type="button">Volver al Dashboard</button>
</a>

</body>
</html>
