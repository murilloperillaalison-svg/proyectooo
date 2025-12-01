<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Usuario</title>
    <link rel="stylesheet" href="css/estilo_tablas.css">
</head>
<body>

<h1>Eliminar Usuario</h1>

<h3>Eliminar por Número de Documento</h3>

<form method="POST" action="index.php?action=deleteusuario">
    <label>Ingrese el número de documento:</label>
    <input type="text" name="numDocum" placeholder="Ejemplo: 123456789" required>
    <button type="submit">Eliminar</button>
</form>

<br><br>

<h2>Listado de Usuarios</h2>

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

    <?php foreach ($usuarios as $usuario): ?>
    <tr>
        
        <td><?= $usuario['idTipoDocum'] ?></td>
        <td><?= $usuario['numDocum'] ?></td>
        <td><?= $usuario['NombreCompleto'] ?></td>
        <td><?= $usuario['correo'] ?></td>
        <td><?= $usuario['telefono'] ?></td>
        <td><?= $usuario['direccion'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<br>

<form action="index.php">
    <button type="submit">Volver</button>
</form>

</body>
</html>
