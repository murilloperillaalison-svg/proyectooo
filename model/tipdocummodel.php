<?php

class tipdocummodel {
    private $conn;
    private $table_name = "tipo_documento";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function gettipdocum() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt -> execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>   