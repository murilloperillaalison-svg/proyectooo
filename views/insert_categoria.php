<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Categoría</title>
    <link rel="stylesheet" href="estilos/categoria.css">
</head>
<body>

<h2>Insertar Categoría</h2>

<form action="index.php?action=insertcategoria" method="POST">
    <label>Nombre de la Categoría</label>
    <input type="text" name="categoria" required>
    <button type="submit">Guardar</button>
</form>

    <a href="index.php?action=admin">
    <button type="button">Volver al Dashboard</button>
</a>

</body>
</html>
