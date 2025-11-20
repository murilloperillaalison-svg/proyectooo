<?php

//conectar a la base de datos, y tabla usuarios

class usermodel {
    private $conn;
    private $table_name = "usuario";

//constructor con la conexion a la base de datos

    public function __construct($db) {
        $this->conn = $db;
    }

//insertar usuario

    public function insertuser($NombreCompleto, $correo, $telefono, $direccion,
    $pass, $idTipoDocum, $numDocum)
    {

//insertar datos en la tabla
        $query = "INSERT INTO " . $this->table_name . "(NombreCompleto, correo, telefono, direccion,
    pass, idTipoDocum, numDocum) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$NombreCompleto, $correo, $telefono, $direccion,
    $pass, $idTipoDocum, $numDocum]);
    }

    
    // Listar productos
    public function getuser() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
}
