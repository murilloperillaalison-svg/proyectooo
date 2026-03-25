<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Factura</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f5f5f5;">
<div style="max-width:750px; margin:50px auto; background:white; border-radius:12px; padding:30px; box-shadow:0 2px 12px rgba(0,0,0,0.1);">
    <h2 style="text-align:center; margin-bottom:5px;">✅ ¡Compra realizada!</h2>
    <p style="text-align:center; color:#666;">Factura #<?= $_GET['idFactura'] ?></p>
    <table style="width:100%; border-collapse:collapse; margin-top:20px;">
        <thead>
            <tr style="background:#007bff; color:white;">
                <th style="padding:12px;">Producto</th>
                <th style="padding:12px;">Cantidad</th>
                <th style="padding:12px;">Precio</th>
                <th style="padding:12px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total = 0;
            foreach ($detalles as $d): 
                $sub = $d['cantidadProduc'] * $d['precioUni'];
                $total += $sub;
            ?>
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:12px;"><?= $d['nombreProducto'] ?></td>
                <td style="padding:12px; text-align:center;"><?= $d['cantidadProduc'] ?></td>
                <td style="padding:12px;">$<?= number_format($d['precioUni'], 0, ',', '.') ?></td>
                <td style="padding:12px;">$<?= number_format($sub, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background:#f8f9fa; font-weight:bold;">
                <td colspan="3" style="padding:12px; text-align:right;">TOTAL:</td>
                <td style="padding:12px;">$<?= number_format($total, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>
    <div style="text-align:center; margin-top:30px;">
        <a href="/paginas/producto.php" 
           style="background:#007bff; color:white; padding:12px 25px; border-radius:8px; text-decoration:none;">
            Seguir comprando
        </a>
    </div>
</div>
</body>
</html>