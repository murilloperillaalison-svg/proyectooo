<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../model/facturamodel.php';
require_once __DIR__ . '/../model/usermodel.php';
require_once __DIR__ . '/../model/detallefacturamodel.php';
require_once __DIR__ . '/../model/productomodel.php';
require_once __DIR__ . '/../dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class facturacontroller
{
    private $conexion;
    private $model;
    private $userModel;
    private $detalleModel;
    private $productoModel;

    public function __construct()
    {
        $db = new database();
        $this->conexion = $db->getConnection();

        $this->model         = new facturamodel($this->conexion);
        $this->userModel     = new usermodel($this->conexion);
        $this->detalleModel  = new detallefacturamodel($this->conexion);
        $this->productoModel = new productomodel($this->conexion);
    }

    private function iniciarSesion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function responderJson(array $data, int $status = 200): void
    {
        while (ob_get_level()) {
            ob_end_clean();
        }

        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // INSERTAR FACTURA (admin)
    public function insertFactura()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=insertfactura");
            exit;
        }

        $idFactura = $this->model->insertFactura(
            $_POST['fecha'],
            date('H:i:s'),
            $_POST['numDocum']
        );

        if ($idFactura === "user_not_found") {
            header("Location: index.php?action=insertfactura&msg=user_not_found");
            exit;
        }

        $this->detalleModel->insertDetalle(
            $_POST['idProducto'],
            $_POST['cantidadProduc'],
            $_POST['precioUni'],
            $idFactura
        );

        $this->detalleModel->actualizarTotalFactura($idFactura);

        header("Location: /index.php?action=listdetallefactura&idFactura=" . $idFactura);
        exit;
    }

    public function listFacturas()
    {
        if (!empty($_GET['buscar'])) {
            return $this->model->buscarFacturas($_GET['buscar']);
        }

        return $this->model->getFacturas();
    }

    public function getUsuarios()
    {
        return $this->userModel->getUsuarios();
    }

    public function getProductos()
    {
        return $this->productoModel->getProductos();
    }

    public function deleteFactura($idFactura)
    {
        return $this->model->deleteFactura($idFactura);
    }

    public function editFacturaForm($id)
    {
        return $this->model->getFacturaById($id);
    }

    public function getFacturaById($id)
    {
        return $this->model->getFacturaById($id);
    }

    // PROCESAR COMPRA (cliente desde carrito)
    public function procesarCompra()
    {
        $this->iniciarSesion();

        if (!isset($_SESSION['numDocum'])) {
            $this->responderJson([
                "success" => false,
                "message" => "Usuario no autenticado"
            ], 401);
        }

        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['carrito']) || empty($data['carrito'])) {
            $this->responderJson([
                "success" => false,
                "message" => "Carrito vacío"
            ], 400);
        }

        try {
            $this->conexion->beginTransaction();

            $idFactura = $this->model->insertFactura(
                date("Y-m-d"),
                date("H:i:s"),
                $_SESSION['numDocum']
            );

            if (!$idFactura || $idFactura === "user_not_found") {
                $this->conexion->rollBack();
                $this->responderJson([
                    "success" => false,
                    "message" => "Error al crear factura"
                ], 500);
            }

            foreach ($data['carrito'] as $item) {

            if (!isset($item['idProducto'], $item['cantidad'], $item['precio'])) {
                continue;
            }

            $idProducto = (int)$item['idProducto'];
            $cantidad   = (int)$item['cantidad'];
            $precio     = (float)$item['precio'];

            if ($cantidad <= 0) {
                $this->conexion->rollBack();
                $this->responderJson([
                    "success" => false,
                    "message" => "Cantidad inválida para el producto $idProducto"
                ], 400);
            }

            $stockActual = $this->productoModel->obtenerStockActual($idProducto);

            if ($stockActual === null) {
                $this->conexion->rollBack();
                $this->responderJson([
                    "success" => false,
                    "message" => "Producto no encontrado: $idProducto"
                ], 404);
            }

            if ($stockActual < $cantidad) {
                $this->conexion->rollBack();
                $this->responderJson([
                    "success" => false,
                    "message" => "No hay stock suficiente para el producto $idProducto. Disponible: $stockActual"
                ], 400);
            }

            $descontado = $this->productoModel->descontarStock($idProducto, $cantidad);

            if (!$descontado) {
                $stockNuevo = $this->productoModel->obtenerStockActual($idProducto);

                $this->conexion->rollBack();
                $this->responderJson([
                    "success" => false,
                    "message" => "No se pudo actualizar el stock del producto $idProducto. Disponible ahora: " . ($stockNuevo ?? 0)
                ], 400);
            }

            $this->detalleModel->insertDetalle(
                $idProducto,
                $cantidad,
                $precio,
                $idFactura
            );
        }

            $this->detalleModel->actualizarTotalFactura($idFactura);

            if (!empty($data['metodoPago'])) {
                $this->model->guardarMetodoPago($idFactura, trim($data['metodoPago']));
            }

            $this->conexion->commit();

            $this->responderJson([
                "success"   => true,
                "idFactura" => $idFactura
            ]);
        } catch (\Throwable $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            error_log("Error en procesarCompra: " . $e->getMessage());

            $this->responderJson([
                "success" => false,
                "message" => "Ocurrió un error al procesar la compra"
            ], 500);
        }
    }

    // GUARDAR MÉTODO DE PAGO
    public function guardarMetodoPago()
    {
        $this->iniciarSesion();

        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data["idFactura"], $data["metodoPago"])) {
            $this->responderJson([
                "success" => false,
                "message" => "Datos incompletos"
            ], 400);
        }

        try {
            $result = $this->model->guardarMetodoPago(
                (int)$data["idFactura"],
                trim($data["metodoPago"])
            );

            $this->responderJson([
                "success" => (bool)$result
            ]);
        } catch (\Throwable $e) {
            error_log("Error en guardarMetodoPago: " . $e->getMessage());

            $this->responderJson([
                "success" => false,
                "message" => "No se pudo guardar el método de pago"
            ], 500);
        }
    }

    // PANTALLA ELEGIR PAGO
    public function elegirPago()
    {
        if (!isset($_GET['idFactura'])) {
            header("Location: /index.php");
            exit;
        }

        $idFactura = (int)$_GET['idFactura'];
        $factura = $this->model->getFacturaById($idFactura);

        if (!$factura) {
            header("Location: /index.php");
            exit;
        }

        $totalFactura = $factura['total'] ?? 0;

        include __DIR__ . '/../views/elegir_pago.php';
    }

    // COMPROBANTE FINAL
    public function comprobante()
    {
        if (!isset($_GET['idFactura'])) {
            header("Location: /index.php");
            exit;
        }

        $idFactura = (int)$_GET['idFactura'];
        $factura   = $this->model->getFacturaById($idFactura);
        $detalles  = $this->model->getDetalleFactura($idFactura);

        if (!$factura) {
            header("Location: /index.php");
            exit;
        }

        include __DIR__ . '/../views/comprobante.php';
    }

    // GENERAR PDF CON DOMPDF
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

        $metodoPago = $factura['metodoPago'] ?? 'Nequi';

        if (stripos($metodoPago, 'Nequi') !== false) {
            $metodoPago = 'Nequi';
        }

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
}