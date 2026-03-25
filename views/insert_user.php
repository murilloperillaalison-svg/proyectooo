<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>insertar usuario</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>

<body>  
 
    <!-- MENSAJES BONITOS -->
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'duplicado'): ?>
        <div class="alert alert-danger">
            ⚠️ Ya existe un usuario con ese número de documento.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'ok'): ?>
        <div class="alert alert-success">
            ✅ Usuario registrado correctamente.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'error'): ?>
        <div class="alert alert-warning">
            ❌ Ocurrió un error al registrar el usuario.
        </div>
    <?php endif; ?>


    <!-- <?php var_dump($docums); ?> -->


    <form action="index.php?action=insertuser" method="POST">

        <h2>Insertar usuario</h2>

        <label for="idTipoDocum">Tipo de documento</label>
        <select id="idTipoDocum" name="idTipoDocum" required>
            <?php foreach ($docums as $docum): ?>
                <option value="<?= $docum['idTipoDocum']; ?>">
                    <?= $docum['tipoDocum']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="numDocum">Número de documento</label>
        <input type="text" id="numDocum" name="numDocum" placeholder="Ingrese su número de documento" required>

        <label for="NombreCompleto">Nombre Completo</label>
        <input type="text" id="NombreCompleto" name="NombreCompleto" placeholder="Ingrese su nombre" required>

        <label for="correo">Correo electrónico</label>
        <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required>    
        <label for="telefono">Telefono</label><input type="text" name="telefono">
        <label for="direccion">direccion</label><input type="text" name="direccion">

        <label for="pass">Contraseña</label>
        <input type="password" id="pass" name="pass" placeholder="Ingrese una contraseña" minlength="6" required>

        <p class="small">La contraseña debe tener al menos 6 caracteres.</p>

        <label for="idCargo">Cargo</label>
            <select name="idCargo" id="idCargo" required>
                <option value="">Seleccione un cargo</option>
                <?php foreach ($cargos as $cargo): ?>
                    <option value="<?= $cargo['idCargo']; ?>">
                        <?= $cargo['cargo']; ?>
                    </option>
                <?php endforeach; ?>
            </select>


        <button type="submit">Registrarse</button>

    </form>

    
    <a href="index.php?action=admin">
    <button type="button">Volver al Dashboard</button>
</a>


</body>
</html>