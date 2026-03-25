<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Entradas</title>
    <link rel="stylesheet" href="estilos/estilo_tablas.css">
    <link rel="stylesheet" href="estilos/ui-general.css">
</head>
<body>
    
    
<h2>Listado de Entradas</h2>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'stock_actualizado'): ?>
    <div style="color:green; font-weight:bold; margin:10px 0;">
        ✅ Entrada registrada y stock actualizado correctamente.
    </div>
<?php endif; ?>

<table>
    <tr>
        <th>ID</th>
        <th>Fecha</th>
        <th>Hora</th>
        <th>Cantidad</th>
        <th>Producto</th>
        <th>Usuario</th>
        <th>Acción</th>
    </tr>

    <?php foreach ($entradas as $e): ?>
    <tr>
        <td><?= $e['idEntrada'] ?></td>
        <td><?= $e['fecha'] ?></td>
        <td><?= $e['hora'] ?></td>
        <td><?= $e['cantEntrada'] ?></td>
        <td><?= $e['producto'] ?></td>
        <td><?= $e['usuario'] ?></td>
      <td>

<a href="index.php?action=editentrada&id=<?= $e['idEntrada'] ?>" 
class="btn-edit">
Editar
</a>

<a href="index.php?action=deleteentrada&id=<?= $e['idEntrada'] ?>"
class="btn-delete"
onclick="return confirm('¿Seguro que deseas eliminar esta entrada?')">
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
