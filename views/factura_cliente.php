<?php
$total = 0;
$fecha = null;

if (!empty($detalles)) {
    $fecha = $detalles[0]['fechaFactura'] ?? null;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Factura #<?= $idFactura ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
@media print {
    .no-print { display:none; }
}
</style>

</head>
<body class="container py-4">

<h3>Factura #<?= $idFactura ?></h3>

<?php if($fecha): ?>
<p><strong>Fecha:</strong> <?= htmlspecialchars($fecha) ?></p>
<?php endif; ?>

<table class="table table-bordered">
<thead>
<tr>
    <th>Producto</th>
    <th>Cantidad</th>
    <th>Precio unitario</th>
    <th>Subtotal</th>
</tr>
</thead>
<tbody>

<?php if(!empty($detalles)): ?>
<?php foreach($detalles as $d): 
    $sub = $d['cantidadProduc'] * $d['precioUni'];
    $total += $sub;
?>
<tr>
    <td><?= htmlspecialchars($d['nombreProducto']) ?></td>
    <td><?= $d['cantidadProduc'] ?></td>
    <td>$<?= number_format($d['precioUni'],0,',','.') ?></td>
    <td>$<?= number_format($sub,0,',','.') ?></td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
    <td colspan="4">No hay productos en esta factura</td>
</tr>
<?php endif; ?>

</tbody>
<tfoot>
<tr>
    <th colspan="3" class="text-end">TOTAL</th>
    <th>$<?= number_format($total,0,',','.') ?></th>
</tr>
</tfoot>
</table>

<div class="no-print">
    <button class="btn btn-primary" onclick="window.print()">Imprimir / Guardar PDF</button>
    <a href="index.php" class="btn btn-secondary">Volver al inicio</a>
</div>

</body>
</html>