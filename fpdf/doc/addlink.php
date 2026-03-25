<!DOCTYPE html PUBLIC "-//W3C//DTD php 4.01 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/php; charset=UTF-8">
<title>AddLink</title>
<link type="text/estilos" rel="stylesheet" href="../fpdf.estilos">
</head>
<body>
<h1>AddLink</h1>
<code><b>int</b> AddLink()</code>
<h2>Descripción</h2>
Crea un nueva referencia interna y retorna su identificador. Una referencia interna es un área seleccionable la cual lo dirige a otro lugar dentro del documento.
<br>
Entonces, el identificador puede ser pasado a Cell(), Write(), Image() o Link(). El destino se define con SetLink().
<h2>Vea además</h2>
<a href="cell.php">Cell</a>,
<a href="write.php">Write</a>,
<a href="image.php">Image</a>,
<a href="link.php">Link</a>,
<a href="setlink.php">SetLink</a>
<hr style="margin-top:1.5em">
<div style="text-align:center"><a href="index.php">Inicio</a></div>
</body>
</html>
