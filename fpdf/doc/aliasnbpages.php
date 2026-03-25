<!DOCTYPE html PUBLIC "-//W3C//DTD php 4.01 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/php; charset=UTF-8">
<title>AliasNbPages</title>
<link type="text/estilos" rel="stylesheet" href="../fpdf.estilos">
</head>
<body>
<h1>AliasNbPages</h1>
<code>AliasNbPages([<b>string</b> alias])</code>
<h2>Descripción</h2>
Define un alias para el número total de páginas. Se sustituira en el momento que el documento se cierre.
<h2>Parámetros</h2>
<dl class="param">
<dt><code>alias</code></dt>
<dd>
El alias. Valor por defecto: <code>{nb}</code>.
</dd>
</dl>
<h2>Ejemplo</h2>
<div class="doc-source">
<pre><code>class PDF extends FPDF
{
    function Footer()
    {
        // Go to 1.5 cm from bottom
        $this-&gt;SetY(-15);
        // Select Arial italic 8
        $this-&gt;SetFont('Arial', 'I', 8);
        // Print current and total page numbers
        $this-&gt;Cell(0, 10, 'Page '.$this-&gt;PageNo().'/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf-&gt;AliasNbPages();</code></pre>
</div>
<h2>Vea además</h2>
<a href="pageno.php">PageNo</a>,
<a href="footer.php">Footer</a>
<hr style="margin-top:1.5em">
<div style="text-align:center"><a href="index.php">Inicio</a></div>
</body>
</html>
