<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Pedidos</title>
    <link rel="stylesheet" href="estilos/estilo_tablas.css">
     <link rel="stylesheet" href="estilos/ui-general.css">
</head>
<body>

<h2>Listado de Pedidos</h2>

<h3>Buscar pedido</h3>

<form method="GET" action="index.php">
    <input type="hidden" name="action" value="listpedido">

    <label>Buscar por ID, Documento o Fecha:</label>
    <input type="text" name="buscar" value="<?= $_GET['buscar'] ?? '' ?>">

    <button class="btn-edit" type="submit">Buscar</button>
</form>

<br>

<table>
    <tr>
        <th>ID Pedido</th>
        <th>Fecha</th>
        <th>Hora</th>
        <th>Cantidad</th>
        <th>Estado</th>
        <th>Documento Usuario</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($pedidos as $p): ?>
        <tr>
            <td><?= $p['idPedido'] ?></td>
            <td><?= $p['fecha'] ?></td>
            <td><?= $p['hora'] ?></td>
            <td><?= $p['cantidad'] ?></td>
           <td><?= $p['nombreEstado'] ?></td>
            <td><?= $p['numDocum'] ?></td>

            <td>
    <a href="index.php?action=editpedido&idPedido=<?= $p['idPedido'] ?>" class="btn-edit">
        Editar
    </a>

    <a href="index.php?action=deletepedido&idPedido=<?= $p['idPedido'] ?>"
       class="btn-delete"
       onclick="return confirm('¿Seguro que deseas eliminar este pedido?');">
        Eliminar
    </a>

    <!--agregado-->
    <a href="index.php?action=listpedidoproducto&idPedido=<?= $p['idPedido'] ?>"
       class="btn-view">
        Ver productos
    </a>
</td>
        </tr>
    <?php endforeach; ?>
</table>

<br>
 
    <form action="index.php" method="GET">
    <input type="hidden" name="action" value="admin">
    
</form>
<div class="section-actions-bottom">
        <a href="index.php?action=admin" class="btn-dashboard">
            Volver al Dashboard
        </a>
    </div>
</body>
</html>
