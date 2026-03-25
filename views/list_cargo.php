<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Cargos</title>
    <link rel="stylesheet" href="estilos/estilo_tablas.css">
    <link rel="stylesheet" href="estilos/ui-general.css">
</head>
<body>

<h2>Listado de Cargos</h2>
<div class="top-section-actions-top">
        <button class="btn-ui btn-new" onclick="location.href='index.php?action=insertcargo'">
            Insertar Cargo
        </button>
    </div>
<table>
    <tr>
        <th>ID</th>
        <th>Cargo</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($cargos as $c): ?>
    <tr>
        <td><?= $c['idCargo'] ?></td>
        <td><?= $c['cargo'] ?></td>
        <td>
            <a href="index.php?action=editcargo&idCargo=<?= $c['idCargo'] ?>" 
               class="btn-edit">
                Editar
            </a>

            <a href="index.php?action=deletecargo&idCargo=<?= $c['idCargo'] ?>" 
               class="btn-delete"
               onclick="return confirm('¿Seguro que deseas eliminar este cargo?')">
                Eliminar
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

 
   <div class="section-actions-bottom">
        <a href="index.php?action=admin" class="btn-dashboard">
            Volver al Dashboard
        </a>
    </div>

</body>
</html>
