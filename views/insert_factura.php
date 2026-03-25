<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Factura</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>
<body>

<h2>Registrar Factura</h2>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'user_not_found'): ?>
    <p style="color:red;">❌ El usuario no existe</p>
<?php endif; ?>

<form action="index.php?action=insertfactura" method="POST">

    <label>Fecha</label>
    <input type="date" name="fecha" required>

<label>Producto</label>
<select name="idProducto" id="productoSelect" required>
    <option value="">Seleccione producto</option>

    <?php foreach ($productos as $p): ?>
        <option 
            value="<?= $p['idProducto'] ?>"
            data-precio="<?= $p['PrecioUni'] ?>">
            <?= $p['nombre'] ?>
        </option>
    <?php endforeach; ?>

</select>

<label>Cantidad</label>
<input type="number" name="cantidadProduc" required>

<label>Precio Unitario</label>
<input type="number" name="precioUni" id="precioInput" readonly required>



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

<script>
document.addEventListener("DOMContentLoaded", function() {

    const selectProducto = document.getElementById("productoSelect");
    const precioInput = document.getElementById("precioInput");

    selectProducto.addEventListener("change", function() {

        let precio = this.options[this.selectedIndex].dataset.precio;

        precioInput.value = precio ? precio : "";

    });

});
</script>




</body>
</html>
