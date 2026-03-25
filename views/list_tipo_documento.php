<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tipos de Documento</title>
    <link rel="stylesheet" href="estilos/tipodoc.css">
</head>
<body>

<div class="tipodoc-page">

    <h2>Tipos de Documento</h2>

    <div class="top-actions">
        <button class="btn btn-new" onclick="location.href='index.php?action=formtipodoc'">
            Nuevo Tipo de Documento
        </button>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'ok'): ?>
        <div class="alert success">✅ Tipo de documento agregado correctamente</div>
    <?php endif; ?>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'error'): ?>
        <div class="alert error">❌ Error al agregar el tipo de documento</div>
    <?php endif; ?>

    <div class="table-wrapper">
        <table class="tipodoc-table">
            <thead>
  
                <tr>
                    <th>ID</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tipos as $t): ?>
                <tr>
                    <td><?= $t['idTipoDocum'] ?></td>
                    <td><?= $t['tipoDocum'] ?></td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-edit" href="index.php?action=edittipodoc&id=<?= $t['idTipoDocum'] ?>">
                                Editar
                            </a>

                            <form action="index.php?action=deletetipodoc"
                                  method="POST"
                                  onsubmit="return confirm('¿Eliminar tipo de documento?');">
                                <input type="hidden" name="idTipoDocum" value="<?= $t['idTipoDocum'] ?>">
                                <button type="submit" class="btn btn-delete">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="bottom-actions">
        <a href="index.php?action=admin" class="btn-dashboard">
            Volver al Dashboard
        </a>
    </div>

</div>

</body>
</html>