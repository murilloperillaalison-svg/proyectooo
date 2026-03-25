<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Listado de Productos</title>
    <link rel="stylesheet" href="estilos/estilo_tablas.css">
    <link rel="stylesheet" href="estilos/ui-general.css">
</head>

<body>

    <h2>Lista de Productos</h2>

    <form method="GET" action="index.php">
        <input type="hidden" name="action" value="listproducto">
        <label>Buscar:</label>
        <input type="text" name="buscar" value="<?= $_GET['buscar'] ?? '' ?>">
        <button type="submit">Buscar</button>
    </form>

    <br>

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] === 'foreign_error'): ?>
            <div style="color:red; font-weight:bold; margin:10px 0;">
                No se puede eliminar este producto porque tiene registros asociados.
            </div>
            
        <?php elseif ($_GET['msg'] === 'eliminado'): ?>
            <div style="color:green; font-weight:bold; margin:10px 0;">
                Producto eliminado correctamente.
            </div>
            
    <?php elseif ($_GET['msg'] === 'error'): ?>
            <div style="color:red; font-weight:bold; margin:10px 0;">
                Ocurrió un error al eliminar el producto.
        
           </div>
    <?php elseif ($_GET['msg'] === 'stock_actualizado'): ?>
           <div style="color:green; font-weight:bold; margin:10px 0;">
               ✅ Entrada registrada y stock actualizado correctamente.
            </div>
            
        <?php endif; ?>
    <?php endif; ?>

    <div class="table-container">
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Foto</th>
                <th>Categoría</th>
                <th>Marca</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>

            <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= $p['idProducto'] ?></td>
                <td><?= $p['nombre'] ?></td>
                <td><?= $p['descripcion'] ?></td>
                <td><?= $p['PrecioUni'] ?></td>
                <td>
                    <?php if ($p['foto']): ?>
                        <img src="<?= $p['foto'] ?>" width="60">
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td><?= $p['idCategoria'] ?></td>
                <td><?= $p['idMarca'] ?></td>
                <td><?= $p['stock'] ?></td>

                <td>
                    <a href="index.php?action=editproducto&idProducto=<?= $p['idProducto'] ?>" class="btn-edit">
                        Editar
                    </a>

                    <a href="index.php?action=deleteproducto&idProducto=<?= $p['idProducto'] ?>" class="btn-delete"
                       onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
                        Eliminar
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <br>

    <div class="section-actions-bottom">
        <a href="index.php?action=admin" class="btn-dashboard">
            Volver al Dashboard
        </a>
    </div>

</body>
</html>