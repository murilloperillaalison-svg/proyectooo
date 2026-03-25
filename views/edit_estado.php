<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Estado</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>
<body>

<h2>Editar Estado</h2>

<form action="index.php?action=updateestado" method="POST">

    <input type="hidden" name="idEstado" value="<?= $estado['idEstado'] ?>">

    <label for="estado">Estado</label>
    <input 
        type="text" 
        name="estado" 
        id="estado"
        value="<?= $estado['estado'] ?>" 
        required
    >

    <button type="submit">Actualizar</button>
</form>

<form action="index.php?action=listestado">
    <button type="submit">Volver</button>
</form>

</body>
</html>
