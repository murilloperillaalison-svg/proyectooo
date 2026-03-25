<?php
if (!isset($idFactura) || !$idFactura) {
    header("Location: /index.php");
    exit;
}

$metodoPago = $metodoPago ?? ($_GET['metodo'] ?? ($factura['metodoPago'] ?? 'Nequi'));

$totalGeneral = 0;
if (!empty($detalles)) {
    foreach ($detalles as $d) {
        $totalGeneral += $d['cantidadProduc'] * $d['precioUni'];
    }
}

$idFormateado = str_pad((int)$idFactura, 6, '0', STR_PAD_LEFT);
$fechaHora    = ($factura['fecha'] ?? date('Y-m-d')) . ' ' . ($factura['hora'] ?? date('H:i:s'));
$cliente      = $factura['NombreCompleto'] ?? '';
$documento    = $factura['numDocum'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura #<?= $idFormateado ?> — FerreMarin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f3f4f6; font-family: 'Segoe UI', sans-serif; padding: 32px 16px; }
        .page { max-width: 720px; margin: 0 auto; }
        .banner-exito { background: #f0fdf4; border: 1px solid #86efac; border-radius: 12px; padding: 14px 20px; display: flex; align-items: center; gap: 10px; margin-bottom: 20px; font-weight: 600; color: #166534; font-size: 15px; }
        .banner-exito .ico { font-size: 20px; }
        .factura-card { background: white; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.08); overflow: hidden; }
        .factura-head { padding: 28px 32px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: flex-start; }
        .factura-head .empresa { font-size: 22px; font-weight: 800; color: #111827; }
        .factura-head .empresa-sub { color: #6b7280; font-size: 13px; margin-top: 3px; }
        .factura-head .num-factura { text-align: right; }
        .factura-head .num-factura .num { font-size: 22px; font-weight: 800; color: #16a34a; }
        .factura-head .num-factura .fecha { color: #6b7280; font-size: 13px; margin-top: 3px; }
        .factura-cliente { padding: 18px 32px; border-bottom: 1px solid #f1f5f9; display: flex; gap: 40px; flex-wrap: wrap; }
        .factura-cliente .dato label { font-size: 11px; font-weight: 700; color: #9ca3af; text-transform: uppercase; }
        .factura-cliente .dato span  { font-size: 15px; font-weight: 600; color: #1f2937; display: block; margin-top: 2px; }
        .factura-tabla { padding: 0 32px; }
        .tabla { width: 100%; border-collapse: collapse; }
        .tabla thead th { padding: 12px 14px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: #6b7280; background: #f9fafb; border-bottom: 1px solid #e5e7eb; }
        .tabla tbody td { padding: 14px 14px; font-size: 14px; color: #374151; border-bottom: 1px solid #f3f4f6; }
        .tabla tbody tr:last-child td { border-bottom: none; }
        .factura-totales { padding: 20px 32px; border-top: 1px solid #e5e7eb; display: flex; flex-direction: column; align-items: flex-end; gap: 8px; }
        .fila-total { display: flex; gap: 60px; justify-content: flex-end; }
        .fila-total .lbl { font-size: 14px; color: #6b7280; }
        .fila-total .val { font-size: 14px; color: #374151; font-weight: 500; min-width: 90px; text-align: right; }
        .linea-total { width: 100%; max-width: 260px; border-top: 2px solid #e5e7eb; margin: 4px 0; }
        .fila-total.grande .lbl { font-size: 16px; font-weight: 700; color: #111827; }
        .fila-total.grande .val { font-size: 18px; font-weight: 800; color: #111827; }
        .factura-metodo { padding: 16px 32px 24px; display: flex; align-items: center; gap: 10px; }
        .metodo-ico { font-size: 22px; }
        .metodo-txt .lbl { font-size: 11px; color: #9ca3af; font-weight: 700; text-transform: uppercase; }
        .metodo-txt .val { font-size: 14px; font-weight: 600; color: #374151; }
        .factura-acciones { padding: 20px 32px 28px; display: flex; gap: 12px; flex-wrap: wrap; border-top: 1px solid #f1f5f9; }
        .btn-seguir { padding: 12px 22px; background: #16a34a; color: white; border: none; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: background .2s; }
        .btn-seguir:hover { background: #15803d; color: white; }
        .btn-imprimir { padding: 12px 22px; background: #111827; color: white; border: none; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: background .2s; }
        .btn-imprimir:hover { background: #1f2937; color: white; }
        .btn-pdf { padding: 12px 22px; background: white; color: #374151; border: 2px solid #e5e7eb; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all .2s; }
        .btn-pdf:hover { border-color: #374151; color: #111827; }
        @media print { body { background: white; padding: 0; } .banner-exito, .factura-acciones { display: none; } .factura-card { box-shadow: none; border-radius: 0; } }
        @media(max-width:520px) { .factura-head, .factura-cliente, .factura-tabla, .factura-totales, .factura-metodo, .factura-acciones { padding-left: 18px; padding-right: 18px; } .factura-head { flex-direction: column; gap: 12px; } .factura-head .num-factura { text-align: left; } }
    </style>
</head>
<body>
<div class="page">

    <?php if (empty($modoPDF)): ?>
    <div class="banner-exito">
        <span class="ico">✅</span> ¡Compra realizada con éxito!
    </div>
    <?php endif; ?>

    <div class="factura-card">

        <div class="factura-head">
            <div>
                <div class="empresa">Factura de Venta</div>
                <div class="empresa-sub">FerreMarin</div>
            </div>
            <div class="num-factura">
                <div class="num"># <?= $idFormateado ?></div>
                <div class="fecha"><?= htmlspecialchars($fechaHora) ?></div>
            </div>
        </div>

        <?php if ($cliente || $documento): ?>
        <div class="factura-cliente">
            <?php if ($cliente): ?>
            <div class="dato">
                <label>Cliente</label>
                <span><?= htmlspecialchars($cliente) ?></span>
            </div>
            <?php endif; ?>
            <?php if ($documento): ?>
            <div class="dato">
                <label>Documento</label>
                <span><?= htmlspecialchars(number_format($documento, 0, ',', '.')) ?></span>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="factura-tabla" style="padding-top:20px; padding-bottom:4px;">
            <table class="tabla">
                <thead>
                    <tr>
                        <th style="text-align:left">Producto</th>
                        <th style="text-align:right">Precio unit.</th>
                        <th style="text-align:center">Cantidad</th>
                        <th style="text-align:right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($detalles)): ?>
                    <?php foreach ($detalles as $d):
                        $sub = $d['cantidadProduc'] * $d['precioUni'];
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($d['nombreProducto'] ?? $d['nombre'] ?? '') ?></td>
                        <td style="text-align:right">$<?= number_format($d['precioUni'], 0, ',', '.') ?></td>
                        <td style="text-align:center"><?= (int)$d['cantidadProduc'] ?></td>
                        <td style="text-align:right">$<?= number_format($sub, 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">Sin productos</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="factura-totales">
            <div class="fila-total">
                <span class="lbl">Subtotal</span>
                <span class="val">$<?= number_format($totalGeneral, 0, ',', '.') ?></span>
            </div>
            <div class="linea-total"></div>
            <div class="fila-total grande">
                <span class="lbl">Total pagado</span>
                <span class="val">$<?= number_format($totalGeneral, 0, ',', '.') ?></span>
            </div>
        </div>

        <div class="factura-metodo">
            <?php if (empty($modoPDF)): ?>
            <span class="metodo-ico">
                <?php
                if (str_contains($metodoPago,'Nequi')) echo '📱';
                elseif (str_contains($metodoPago,'Bancolombia')) echo '🏦';
                elseif (str_contains($metodoPago,'Tarjeta')) echo '💳';
                else echo '💰';
                ?>
            </span>
            <?php endif; ?>
            <div class="metodo-txt">
                <div class="lbl">Método de pago</div>
                <div class="val"><?= htmlspecialchars($metodoPago) ?></div>
            </div>
        </div>

        <?php if (empty($modoPDF)): ?>
        <div class="factura-acciones">
            <a href="/paginas/producto.php" class="btn-seguir">
                🛒 Seguir comprando
            </a>
            <button onclick="window.print()" class="btn-imprimir">
                🖨️ Imprimir factura
            </button>
            <a href="/index.php?action=generarpdf&idFactura=<?= (int)$idFactura ?>"
               class="btn-pdf"
               target="_blank">
                📄 Ver PDF
            </a>
        </div>
        <?php endif; ?>

    </div>
</div>
</body>
</html>