<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Tipo de Documento</title>
    <link rel="stylesheet" href="estilos/insert_user.css">
</head>
<body>

<h2>Editar Tipo de Documento</h2>

<form action="index.php?action=updatetipodoc" method="POST">

    <input type="hidden" name="idTipoDocum" value="<?= $tipo['idTipoDocum'] ?>">

    <label for="tipoDocum">Tipo de Documento</label>
    <input 
        type="text" 
        name="tipoDocum" 
        id="tipoDocum" 
        value="<?= $tipo['tipoDocum'] ?>" 
        required
    >

    <button type="submit">Actualizar</button>

    <form action="index.php?action=list_tipo_documento">
    <button>Volver</button>
</form>
    
</form>

</body>
</html>
