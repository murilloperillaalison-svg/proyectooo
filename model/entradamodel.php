<?php
class entradamodel {
    private $conn;
    private $table = "entrada";

    public function __construct($db) {
        $this->conn = $db;
    }

    // LISTAR ENTRADAS
    public function getEntradas() {
        $sql = "SELECT 
                    e.*, 
                    p.nombre AS producto,
                    u.NombreCompleto AS usuario
                FROM entrada e
                INNER JOIN producto p ON e.idProducto = p.idProducto
                INNER JOIN usuario u ON e.numDocum = u.numDocum
                ORDER BY e.idEntrada DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // INSERTAR ENTRADA + actualizar stock
    public function insertEntrada($fecha, $cantEntrada, $idProducto, $numDocum) {
        // 1. Insertar la entrada
        $sql = "INSERT INTO entrada (fecha, hora, cantEntrada, idProducto, numDocum)
                VALUES (?, CURTIME(), ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$fecha, $cantEntrada, $idProducto, $numDocum]);

        // 2. Sumar la cantidad al stock del producto
        $sqlStock = "UPDATE producto SET stock = stock + ? WHERE idProducto = ?";
        $stmtStock = $this->conn->prepare($sqlStock);
        return $stmtStock->execute([$cantEntrada, $idProducto]);
    }

    // OBTENER ENTRADA POR ID
    public function getEntradaById($id) {
        $sql = "SELECT * FROM entrada WHERE idEntrada = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ACTUALIZAR ENTRADA + ajustar stock con la diferencia
    public function updateEntrada($id, $fecha, $cantEntrada, $idProducto, $numDocum) {
        // 1. Obtener cantidad y producto anteriores
        $stmtOld = $this->conn->prepare("SELECT cantEntrada, idProducto FROM entrada WHERE idEntrada = ?");
        $stmtOld->execute([$id]);
        $old = $stmtOld->fetch(PDO::FETCH_ASSOC);

        // 2. Actualizar la entrada
        $sql = "UPDATE entrada SET fecha = ?, cantEntrada = ?, idProducto = ?, numDocum = ? WHERE idEntrada = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$fecha, $cantEntrada, $idProducto, $numDocum, $id]);

        // 3. Si cambió el producto, restar del producto anterior y sumar al nuevo
        if ($old['idProducto'] != $idProducto) {
            // Restar del producto anterior
            $sqlResta = "UPDATE producto SET stock = stock - ? WHERE idProducto = ?";
            $stmtResta = $this->conn->prepare($sqlResta);
            $stmtResta->execute([$old['cantEntrada'], $old['idProducto']]);

            // Sumar al nuevo producto
            $sqlSuma = "UPDATE producto SET stock = stock + ? WHERE idProducto = ?";
            $stmtSuma = $this->conn->prepare($sqlSuma);
            return $stmtSuma->execute([$cantEntrada, $idProducto]);
        }

        // 4. Mismo producto — ajustar con la diferencia
        $diferencia = $cantEntrada - $old['cantEntrada'];
        $sqlStock = "UPDATE producto SET stock = stock + ? WHERE idProducto = ?";
        $stmtStock = $this->conn->prepare($sqlStock);
        return $stmtStock->execute([$diferencia, $idProducto]);
    }

    // ELIMINAR ENTRADA
    
    public function deleteEntrada($id) {
    // 1. Obtener cantidad y producto antes de eliminar
    $stmtOld = $this->conn->prepare("SELECT cantEntrada, idProducto FROM entrada WHERE idEntrada = ?");
    $stmtOld->execute([$id]);
    $old = $stmtOld->fetch(PDO::FETCH_ASSOC);

    // 2. Restar el stock del producto
    if ($old) {
        $sqlStock = "UPDATE producto SET stock = stock - ? WHERE idProducto = ?";
        $stmtStock = $this->conn->prepare($sqlStock);
        $stmtStock->execute([$old['cantEntrada'], $old['idProducto']]);
    }

    // 3. Eliminar la entrada
    $sql = "DELETE FROM entrada WHERE idEntrada = ?";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([$id]);
}
}