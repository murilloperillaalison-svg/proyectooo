<?php
require('fpdf/fpdf.php');
require_once 'config/database.php';

if (!isset($_GET['idFactura'])) {
    die("Factura no especificada");
}

$idFactura = $_GET['idFactura'];

$db = new database();
$conn = $db->getConnection();

/* ===========================
   OBTENER DATOS DE FACTURA
=========================== */

$sqlFactura = "SELECT 
                    f.*,
                    u.NombreCompleto
               FROM factura f
               INNER JOIN usuario u ON f.numDocum = u.numDocum
               WHERE f.idFactura = ?";

$stmtFactura = $conn->prepare($sqlFactura);
$stmtFactura->execute([$idFactura]);
$factura = $stmtFactura->fetch(PDO::FETCH_ASSOC);

if (!$factura) {
    die("Factura no encontrada");
}

/* ===========================
   OBTENER DETALLE FACTURA
=========================== */

$sqlDetalle = "SELECT 
                    d.cantidadProduc,
                    d.precioUni,
                    d.subTotal,
                    p.nombre
               FROM detallefactura d
               INNER JOIN producto p ON d.idProducto = p.idProducto
               WHERE d.idFactura = ?";

$stmtDetalle = $conn->prepare($sqlDetalle);
$stmtDetalle->execute([$idFactura]);
$detalles = $stmtDetalle->fetchAll(PDO::FETCH_ASSOC);


/* ===========================
   CREAR PDF
=========================== */

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

// Título
$pdf->Cell(190,10,'FACTURA DE COMPRA',0,1,'C');
$pdf->Ln(5);

// Información factura
$pdf->SetFont('Arial','',12);
$pdf->Cell(100,8,'Factura #: '.$factura['idFactura'],0,1);
$pdf->Cell(100,8,'Fecha: '.$factura['fecha'],0,1);
$pdf->Cell(100,8,'Hora: '.$factura['hora'],0,1);
$pdf->Cell(100,8,'Cliente: '.$factura['NombreCompleto'],0,1);
$pdf->Cell(100,8,'Documento: '.$factura['numDocum'],0,1);

$pdf->Ln(10);

// Encabezado tabla
$pdf->SetFont('Arial','B',12);
$pdf->Cell(70,8,'Producto',1);
$pdf->Cell(30,8,'Cantidad',1);
$pdf->Cell(40,8,'Precio',1);
$pdf->Cell(40,8,'Subtotal',1);
$pdf->Ln();

// Datos detalle
$pdf->SetFont('Arial','',11);

$totalGeneral = 0;

foreach ($detalles as $d) {

    $pdf->Cell(70,8,$d['nombre'],1);
    $pdf->Cell(30,8,$d['cantidadProduc'],1);
    $pdf->Cell(40,8,number_format($d['precioUni'],0,',','.'),1);
    $pdf->Cell(40,8,number_format($d['subTotal'],0,',','.'),1);
    $pdf->Ln();

    $totalGeneral += $d['subTotal'];
}

// Total final
$pdf->SetFont('Arial','B',12);
$pdf->Cell(140,10,'TOTAL',1);
$pdf->Cell(40,10,number_format($totalGeneral,0,',','.'),1);

$pdf->Output();
?>
