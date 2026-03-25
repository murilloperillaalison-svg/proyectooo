<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Categoría</title>

    <!-- MISMO estilos QUE CARGO -->
    <link rel="stylesheet" href="estilos/categoria.css">
</head>
<body>

<div class="center-wrapper">
    <div class="wrapper-box">

        <h2 class="form-title">Editar Categoría</h2>

        <form action="index.php?action=updatecategoria" method="POST">

            <input type="hidden" name="idCategoria" value="<?= $categoria['idCategoria'] ?>">

            <label>Nombre de la Categoría</label>
            <input type="text" name="categoria" value="<?= $categoria['categoria'] ?>" required>

            <button type="submit" class="btn-primary">
                Actualizar
            </button>

        </form>

        <a href="index.php?action=listcategoria">
    <button type="button">Volver a la lista</button>
</a>

    </div>
</div>

</body>
</html>
