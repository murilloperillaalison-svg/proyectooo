<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Marca</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>
<body>

<form action="index.php?action=updatemarca" method="POST">

    <h2>Editar Marca</h2>

    <input type="hidden" name="idMarca" value="<?= $marca['idMarca'] ?>">

    <label>Nombre de la Marca</label>
    <input type="text" name="marca" value="<?= $marca['marca'] ?>" required>

    <button type="submit">Actualizar</button>

</form>

<a href="index.php?action=listmarca">
    <button type="button">Volver a la lista</button>
</a>

</body>
</html>
