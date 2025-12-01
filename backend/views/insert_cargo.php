<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Cargo</title>
    <link rel="stylesheet" href="css/insert_user.css">
</head>
<body>

<form action="index.php?action=insertcargo" method="POST">

    <h2>Insertar Cargo</h2>

    <label for="cargo">Nombre del Cargo</label>
    <input type="text" id="cargo" name="cargo" required>

    <button type="submit">Guardar</button>

</form>

<form action="index.php">
    <button>Volver</button>
</form>

</body>
</html>
