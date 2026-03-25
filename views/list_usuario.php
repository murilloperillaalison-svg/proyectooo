<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Usuarios</title>
    <link rel="stylesheet" href="estilos/estilo_tablas.css">
    <link rel="stylesheet" href="estilos/categoria.css">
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

<br>
<?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] === 'foreign_error'): ?>
        <div style="color:red; font-weight:bold; margin:10px 0;">
            No se puede eliminar este usuario porque tiene registros asociados.
        </div>
    <?php elseif ($_GET['msg'] === 'eliminado'): ?>
        <div style="color:green; font-weight:bold; margin:10px 0;">
            Usuario eliminado correctamente.
        </div>
    <?php endif; ?>
<?php endif; ?>
<table>
    <tr>
        <th>ID</th>
        <th>Número</th>
        <th>Nombre Completo</th>
        <th>Correo</th>
        <th>Teléfono</th>
        <th>Dirección</th>
        <th>Cargo</th> <!-- ✅ NUEVA COLUMNA -->
        <th>Acciones</th>
    </tr>

    <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?= $u['TipoDocum'] ?? 'Sin tipo' ?></td>
            <td><?= $u['numDocum'] ?></td>
            <td><?= $u['NombreCompleto'] ?></td>
            <td><?= $u['correo'] ?></td>
            <td><?= $u['telefono'] ?></td>
            <td><?= $u['direccion'] ?></td>

            <!-- ✅ MOSTRAR CARGO -->
            <td><?= $u['NombreCargo'] ?? 'Sin cargo' ?></td>

           <td>
    <!-- EDITAR -->
    <a href="index.php?action=edituser&numDocum=<?= $u['numDocum'] ?>"
       class="btn-edit">
        Editar
    </a>

    <!-- ELIMINAR -->
    <a href="index.php?action=deleteusuario&numDocum=<?= $u['numDocum'] ?>"
       class="btn-delete"
       onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">
        Eliminar
    </a>
</td>
        </tr>
    <?php endforeach; ?>
</table>

<br>


   
    <a href="index.php?action=admin">
    <button type="button">Volver al Dashboard</button>
</a>

</body>
</html>
