<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Pedido</title>
    <link rel="stylesheet" href="css/insert_user.css">
</head>
<body>

<form action="index.php?action=insertpedido" method="POST">

    <h2>Insertar Pedido</h2>

    <label for="fecha">Fecha</label>
    <input type="date" id="fecha" name="fecha" required>

    <label for="idEstado">Estado</label>
    <input type="number" id="idEstado" name="idEstado" required>

    <label for="cantidad">Cantidad</label>
    <input type="number" id="cantidad" name="cantidad" required>

    <label for="hora">Hora</label>
    <input type="time" id="hora" name="hora" required>

    <button type="submit">Guardar</button>
</form>

<form action="index.php">
    <button>Volver</button>
</form>

</body>
</html>
