<?php
class detallefacturamodel {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // INSERTAR
    public function insertDetalle($idProducto, $cantidad, $precio, $idFactura) {

        $subTotal = $cantidad * $precio;

        $sql = "INSERT INTO detallefactura 
                (idProducto, cantidadProduc, precioUni, subTotal, idFactura)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $idProducto,
            $cantidad,
            $precio,
            $subTotal,
            $idFactura
        ]);
    }

    // LISTAR POR FACTURA
   public function getDetallesByFactura($idFactura) {

    $sql = "SELECT 
                d.*,
                p.nombre AS nombreProducto
            FROM detallefactura d
            INNER JOIN producto p ON d.idProducto = p.idProducto
            WHERE d.idFactura = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$idFactura]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    // ELIMINAR
    public function deleteDetalle($idDetalleFactura) {

        $stmt = $this->conn->prepare(
            "DELETE FROM detallefactura WHERE idDetalleFactura = ?"
        );
        return $stmt->execute([$idDetalleFactura]);
    }


    public function actualizarTotalFactura($idFactura) {

    $sql = "SELECT SUM(subTotal) as total 
            FROM detallefactura 
            WHERE idFactura = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$idFactura]);
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    $total = $resultado['total'] ?? 0;

    $update = $this->conn->prepare(
        "UPDATE factura SET total = ? WHERE idFactura = ?"
    );

    $update->execute([$total, $idFactura]);
}


}
