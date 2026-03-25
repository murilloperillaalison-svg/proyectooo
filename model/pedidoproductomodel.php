
<?php

class pedidoproductomodel {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Insertar producto al pedido
    public function insertPedidoProducto($idPedido, $idProducto) {

        $sql = "INSERT INTO pedidoproducto (idPedido, idProducto)
                VALUES (?, ?)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$idPedido, $idProducto]);
    }

    // Listar productos de un pedido
    public function getProductosByPedido($idPedido) {

        $sql = "SELECT 
                    pp.idPedidoProducto,
                    p.idProducto,
                    p.nombre,
                    p.PrecioUni
                FROM pedidoproducto pp
                INNER JOIN producto p ON pp.idProducto = p.idProducto
                WHERE pp.idPedido = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$idPedido]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Eliminar producto del pedido
    public function deletePedidoProducto($idPedidoProducto) {

        $sql = "DELETE FROM pedidoproducto WHERE idPedidoProducto = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$idPedidoProducto]);
    }
}
