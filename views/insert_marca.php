<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Marca</title>
    <link rel="stylesheet" href="estilos/categoria.css">
</head>
<body>

<h2>Insertar Marca</h2>

<form action="index.php?action=insertmarca" method="POST">

    <label>Nombre de la Marca</label>
    <input type="text" name="marca" required>

    <button type="submit">Guardar</button>

</form>

 
    <a href="index.php?action=admin">
    <button type="button">Volver al Dashboard</button>
</a>

</body>
</html>
