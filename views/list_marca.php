<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Marcas</title>

    <!-- ESTILOS -->
    <link rel="stylesheet" href="estilos/estilo_tablas.css">
     <link rel="stylesheet" href="estilos/ui-general.css">
</head>
<body>

<h2>Listado de Marcas</h2>

<!-- BUSCADOR -->
<form method="GET" action="index.php" style="margin-bottom:15px;">
    <input type="hidden" name="action" value="listmarca">

    <label>Buscar marca:</label>
    <input type="text" name="buscar" value="<?= $_GET['buscar'] ?? '' ?>">
    <button type="submit">Buscar</button>
</form>

<div class="section-actions-top">
        <button class="btn-ui btn-new" onclick="location.href='index.php?action=insertmarca'">
             Nueva Marca
        </button>
    </div>

<table>
    <tr>
        <th>ID</th>
        <th>Marca</th>
        <th>Acciones</th>
    </tr>

    <?php if (!empty($marcas)): ?>
        <?php foreach ($marcas as $m): ?>
            <tr>
                <td><?= $m['idMarca'] ?></td>
                <td><?= $m['marca'] ?></td>
                <td>
                    <!-- EDITAR -->
                    <a href="index.php?action=editmarca&idMarca=<?= $m['idMarca'] ?>" class="btn-edit">
                        Editar
                    </a>

                    <!-- ELIMINAR -->
                    <a href="index.php?action=deletemarca&idMarca=<?= $m['idMarca'] ?>"
                       class="btn-delete"
                       onclick="return confirm('¿Seguro que deseas eliminar esta marca?')">
                        Eliminar
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="3">No hay marcas registradas</td>
        </tr>
    <?php endif; ?>
</table>

 
  <div class="section-actions-bottom">
        <a href="index.php?action=admin" class="btn-dashboard">
            Volver al Dashboard
        </a>
    </div>
</body>
</html>
