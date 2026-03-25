<!DOCTYPE html PUBLIC "-//W3C//DTD php 4.01 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/php; charset=UTF-8">
<title>Text</title>
<link type="text/estilos" rel="stylesheet" href="../fpdf.estilos">
</head>
<body>
<h1>Text</h1>
<code>Text(<b>float</b> x, <b>float</b> y, <b>string</b> txt)</code>
<h2>Descripción</h2>
Imprime una cadena de carácteres. El origen es a la izquierda del primer carácter, sobre la línea base. Este método permite colocar una cadena precisamente en la página, pero es usualmente más fácil usar Cell(), MultiCell() o Write() los cuales son los métodos estándades para imprimir texto.
<h2>Parámetros</h2>
<dl class="param">
<dt><code>x</code></dt>
<dd>
Abscisa del origen.
</dd>
<dt><code>y</code></dt>
<dd>
Ordenada del origen.
</dd>
<dt><code>txt</code></dt>
<dd>
Cadena a ser impresa.
</dd>
</dl>
<h2>Vea además</h2>
<a href="setfont.php">SetFont</a>,
<a href="settextcolor.php">SetTextColor</a>,
<a href="cell.php">Cell</a>,
<a href="multicell.php">MultiCell</a>,
<a href="write.php">Write</a>
<hr style="margin-top:1.5em">
<div style="text-align:center"><a href="index.php">Inicio</a></div>
</body>
</html>
