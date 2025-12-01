<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Cargos</title>
    <link rel="stylesheet" href="css/estilo_tablas.css">
</head>

<body>

<h2>Listado de Cargos</h2>

<table>
    <tr>
        <th>ID Cargo</th>
        <th>Nombre del Cargo</th>
    </tr>

    <?php foreach ($cargos as $c): ?>
        <tr>
            <td><?= $c['idCargo'] ?></td>
            <td><?= $c['cargo'] ?></td>
        </tr>
    <?php endforeach; ?>

</table>

<form action="index.php">
    <button>Volver</button>
</form>

</body>
</html>
