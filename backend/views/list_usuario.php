<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Usuarios</title>
    <link rel="stylesheet" href="css/estilo_tablas.css">
</head>
<body>

<h2>Listado de Usuarios</h2>

<h3>Buscar usuario</h3>

<form method="GET" action="index.php">
    <input type="hidden" name="action" value="listusuario">

    <label>Buscar por nombre, correo o documento:</label>
    <input type="text" name="buscar" value="<?= $_GET['buscar'] ?? '' ?>">

    <button type="submit">Buscar</button>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Tipo Doc</th>
        <th>Número</th>
        <th>Nombre Completo</th>
        <th>Correo</th>
        <th>Teléfono</th>
        <th>Dirección</th>
    </tr>

    <?php foreach ($usuarios as $u): ?>
        <tr>
            
            <td><?= $u['idTipoDocum'] ?></td>
            <td><?= $u['numDocum'] ?></td>
            <td><?= $u['NombreCompleto'] ?></td>
            <td><?= $u['correo'] ?></td>
            <td><?= $u['telefono'] ?></td>
            <td><?= $u['direccion'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<form action="index.php?action=dashboard" method="post">
    <button type="submit">Volver</button>
</form>

</body>
</html>
