<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Categoría</title>
    <link rel="stylesheet" href="css/categoria.css">
</head>
<body>

<h2>Insertar Categoría</h2>

<form action="index.php?action=insertcategoria" method="POST">
    <label for="categoria">Nombre de la Categoría</label><br>
    <input type="text" id="categoria" name="categoria" required><br><br>

    <button type="submit">Guardar</button>
</form>

<form action="index.php?action=dashboard" method="get">
    <button type="submit">Volver</button>
</form>

</body>
</html>
