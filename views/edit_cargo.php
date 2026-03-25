<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Cargo</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>
<body>

<form action="index.php?action=updatecargo" method="POST">
    <h2>Editar Cargo</h2>

    <input type="hidden" name="idCargo" value="<?= $cargo['idCargo'] ?>">

    <label>Nombre del Cargo</label>
    <input type="text" name="cargo" value="<?= $cargo['cargo'] ?>" required>

    <button type="submit">Actualizar</button>
</form>

<form action="index.php?action=listcargo">
    <button>Volver</button>
</form>

</body>
</html>
