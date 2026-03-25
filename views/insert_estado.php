<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Estado</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>
<body>

<h2>Nuevo Estado</h2>

<form action="index.php?action=insertestado" method="POST">

    <label for="estado">Estado</label>
    <input 
        type="text" 
        name="estado" 
        id="estado" 
        required
    >

    <button type="submit">Guardar</button>
</form>

 
    <a href="index.php?action=admin">
    <button type="button">Volver al Dashboard</button>
</a>

</body>
</html>
