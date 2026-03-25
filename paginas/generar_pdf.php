public function generarPDF($idFactura)
{
    $idFactura = (int)$idFactura;

    if ($idFactura <= 0) {
        http_response_code(400);
        exit('Factura inválida');
    }

    $factura  = $this->model->getFacturaById($idFactura);
    $detalles = $this->model->getDetalleFactura($idFactura);

    if (!$factura) {
        http_response_code(404);
        exit('Factura no encontrada');
    }

    $metodoPago = $factura['metodoPago'] ?? 'No registrado';
    $modoPDF = true;

    while (ob_get_level()) {
        ob_end_clean();
    }

    ob_start();
    include __DIR__ . '/../views/comprobante.php';
    $html = ob_get_clean();

    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $options->set('isHtml5ParserEnabled', true);
    $options->set('defaultFont', 'Arial');

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html, 'UTF-8');
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $nombreArchivo = 'Factura_' . str_pad($idFactura, 6, '0', STR_PAD_LEFT) . '.pdf';

    $dompdf->stream($nombreArchivo, [
        'Attachment' => false
    ]);
    exit;
}