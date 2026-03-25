<?php
class pedidomodel {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // INSERTAR
 public function insertPedido($fecha, $idEstado, $cantidad, $hora, $numDocum) {

    // VALIDAR USUARIO CORRECTAMENTE
    $check = $this->conn->prepare(
        "SELECT numDocum FROM usuario WHERE numDocum = ?"
    );
    $check->execute([$numDocum]);

    $usuario = $check->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        return "user_not_found";
    }

    $sql = "INSERT INTO pedido (fecha, idEstado, cantidad, hora, numDocum)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([$fecha, $idEstado, $cantidad, $hora, $numDocum]);
}


    // LISTAR
public function getPedidos() {
    $sql = "SELECT 
                p.*,
                e.estado AS nombreEstado
            FROM pedido p
            LEFT JOIN estado e ON p.idEstado = e.idEstado
            ORDER BY p.idPedido DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    // BUSCAR
   public function buscarPedidos($buscar) {
    $sql = "SELECT 
                p.*,
                e.estado AS nombreEstado
            FROM pedido p
LEFT JOIN estado e ON p.idEstado = e.idEstado
            WHERE p.idPedido LIKE ?
               OR p.numDocum LIKE ?
               OR p.fecha LIKE ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute([
        "%$buscar%",
        "%$buscar%",
        "%$buscar%"
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    // OBTENER POR ID
    public function getPedidoById($idPedido) {
        $sql = "SELECT * FROM pedido WHERE idPedido = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$idPedido]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ACTUALIZAR
    public function updatePedido($idPedido, $fecha, $idEstado, $cantidad, $hora, $numDocum) {

        // 🔒 VALIDAR QUE EL USUARIO EXISTA
       $check = $this->conn->prepare( "SELECT numDocum FROM usuario WHERE numDocum = ?");
$check->execute([$numDocum]);

$usuario = $check->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    return "user_not_found";
}

        $sql = "UPDATE pedido SET
                fecha = ?, idEstado = ?, cantidad = ?, hora = ?, numDocum = ?
                WHERE idPedido = ?";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$fecha, $idEstado, $cantidad, $hora, $numDocum, $idPedido]);
    }

    // ELIMINAR
    public function deletePedido($idPedido) {
        try {

            // borrar productos del pedido
            $stmt1 = $this->conn->prepare("DELETE FROM pedidoproducto WHERE idPedido = ?");
            $stmt1->execute([$idPedido]);

            // borrar pedido
            $stmt2 = $this->conn->prepare("DELETE FROM pedido WHERE idPedido = ?");
            $stmt2->execute([$idPedido]);

            return true;

        } catch (PDOException $e) {
            return "foreign_error";
        }
    }
}
