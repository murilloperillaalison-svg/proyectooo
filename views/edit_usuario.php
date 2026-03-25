<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>

<body>

<?php if (!$usuario): ?>
    <p>Usuario no encontrado.</p>
    <a href="index.php?action=listusuario">
        <button>Volver</button>
    </a>
<?php exit; endif; ?>

<form action="index.php?action=updateuser" method="POST">

    <h2>Editar Usuario</h2>

    <!-- Documento actual -->
    <input type="hidden" name="numDocumActual" value="<?= $usuario['numDocum'] ?>">

    <!-- TIPO DE DOCUMENTO -->
    <label>Tipo de Documento</label>
    <select name="idTipoDocum" required>
        <?php foreach ($docums as $docum): ?>
            <option 
                value="<?= $docum['idTipoDocum']; ?>"
                <?= ($docum['idTipoDocum'] == $usuario['idTipoDocum']) ? 'selected' : ''; ?>
            >
                <?= $docum['tipoDocum']; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <!-- NUMERO DOCUMENTO -->
    <label>Número de Documento</label>
    <input type="text" name="numDocum" value="<?= $usuario['numDocum'] ?>" required>

    <!-- NOMBRE -->
    <label>Nombre Completo</label>
    <input type="text" name="NombreCompleto" value="<?= $usuario['NombreCompleto'] ?>" required>

    <!-- CORREO -->
    <label>Correo</label>
    <input type="email" name="correo" value="<?= $usuario['correo'] ?>" required>

    <!-- TELÉFONO -->
    <label>Teléfono</label>
    <input type="text" name="telefono" value="<?= $usuario['telefono'] ?>" required>

    <!-- DIRECCIÓN -->
    <label>Dirección</label>
    <input type="text" name="direccion" value="<?= $usuario['direccion'] ?>" required>

    <!-- CARGO -->
    <label>Cargo</label>
    <select name="idCargo" required>
        <?php foreach ($cargos as $cargo): ?>
            <option 
                value="<?= $cargo['idCargo']; ?>"
                <?= ($cargo['idCargo'] == $usuario['idCargo']) ? 'selected' : ''; ?>
            >
                <?= $cargo['cargo']; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Actualizar</button>

</form>

<a href="index.php?action=listusuario">
    <button type="button">Volver a la lista</button>
</a>

</body>
</html>
