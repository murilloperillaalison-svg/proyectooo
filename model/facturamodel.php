<?php
class facturamodel {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function insertFactura($fecha, $hora, $numDocum) {
        $check = $this->conn->prepare("SELECT numDocum FROM usuario WHERE numDocum = ?");
        $check->execute([$numDocum]);
        if ($check->rowCount() == 0) return "user_not_found";

        $stmt = $this->conn->prepare("INSERT INTO factura (fecha, total, hora, numDocum) VALUES (?, 0, ?, ?)");
        $stmt->execute([$fecha, $hora, $numDocum]);
        return $this->conn->lastInsertId();
    }

    public function getFacturas() {
        $sql = "SELECT f.*, u.NombreCompleto
                FROM factura f
                INNER JOIN usuario u ON f.numDocum = u.numDocum
                ORDER BY f.idFactura DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarFacturas($buscar) {
        $sql = "SELECT f.*, u.NombreCompleto
                FROM factura f
                INNER JOIN usuario u ON f.numDocum = u.numDocum
                WHERE f.idFactura LIKE ? OR f.numDocum LIKE ? OR f.fecha LIKE ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["%$buscar%", "%$buscar%", "%$buscar%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteFactura($idFactura) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM factura WHERE idFactura = ?");
            $stmt->execute([$idFactura]);
            return true;
        } catch (PDOException $e) { return false; }
    }

    public function getFacturaById($idFactura) {
        $sql = "SELECT f.*, u.NombreCompleto
                FROM factura f
                INNER JOIN usuario u ON f.numDocum = u.numDocum
                WHERE f.idFactura = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$idFactura]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getDetalleFactura($idFactura) {
        $sql = "SELECT d.*, p.nombre, p.nombre AS nombreProducto
                FROM detallefactura d
                INNER JOIN producto p ON d.idProducto = p.idProducto
                WHERE d.idFactura = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$idFactura]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // NUEVO: guardar método de pago
    public function guardarMetodoPago($idFactura, $metodoPago) {
        try {
            $stmt = $this->conn->prepare("UPDATE factura SET metodoPago = ? WHERE idFactura = ?");
            $stmt->execute([$metodoPago, $idFactura]);
            return true;
        } catch (PDOException $e) { return false; }
    }

}