<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Tipo de Documento</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>
<body>

<h2>Nuevo Tipo de Documento</h2>

<form action="index.php?action=inserttipodoc" method="POST">

    <label for="tipoDocum">Tipo de Documento</label>
    <input type="text" name="tipoDocum" id="tipoDocum" maxlength="5" required>

    <button type="submit">Guardar</button>

</form>

 
    <a href="index.php?action=admin">
    <button type="button">Volver al Dashboard</button>
</a>


</body>
</html>
