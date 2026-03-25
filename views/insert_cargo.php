<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Cargo</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>
<body>

<form action="index.php?action=insertcargo" method="POST">
    <h2>Insertar Cargo</h2>

    <label>Nombre del Cargo</label>
    <input type="text" name="cargo" required>

    <button type="submit">Guardar</button>
</form>

 
    <a href="index.php?action=admin">
    <button type="button">Volver al Dashboard</button>
</a>

</body>
</html>
