<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Categorías</title>
    <link rel="stylesheet" href="estilos/estilo_tablas.css">
    <link rel="stylesheet" href="estilos/ui-general.css">
    
</head>
<body>

<h2>Lista de Categorías</h2>

<form method="GET" action="index.php" style="margin-bottom:15px;">
    <input type="hidden" name="action" value="listcategoria">

    <label>Buscar categoría:</label>
    <input type="text" name="buscar" value="<?= $_GET['buscar'] ?? '' ?>">
    <button class="btn-ui btn-new" type="submit">Buscar</button>
</form>
<div class="section-actions-top">
        <button class="btn-ui btn-new" onclick="location.href='index.php?action=insertcategoria'">
             Nueva Categoría
        </button>
    </div>

<table>
    <tr>
        <th>ID</th>
        <th>Categoría</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($categorias as $cat): ?>
        <tr>
            <td><?= $cat['idCategoria'] ?></td>
            <td><?= $cat['categoria'] ?></td>
            <td>
                <a href="index.php?action=editcategoria&idCategoria=<?= $cat['idCategoria'] ?>" class="btn-edit">
    Editar
</a>

<a href="index.php?action=deletecategoria&idCategoria=<?= $cat['idCategoria'] ?>"
   class="btn-delete"
   onclick="return confirm('¿Seguro que deseas eliminar esta categoría?')">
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
