<?php

// Modelo de usuarios
class usermodel {
    private $conn;
    private $table_name = "usuario";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Insertar usuario
    public function insertuser($NombreCompleto, $correo, $telefono, $direccion,
        $pass, $idTipoDocum, $numDocum)
    {
        $query = "INSERT INTO " . $this->table_name . "
        (NombreCompleto, correo, telefono, direccion, pass, idTipoDocum, numDocum)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            $NombreCompleto, 
            $correo, 
            $telefono, 
            $direccion,
            $pass, 
            $idTipoDocum, 
            $numDocum
        ]);
    }

    // Listar usuarios
    public function getuser() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar usuario por nombre, correo o documento
    public function buscarUsuario($buscar) {

        $query = "SELECT * FROM usuario 
                  WHERE NombreCompleto LIKE ?
                  OR correo LIKE ?
                  OR numDocum LIKE ?";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            "%$buscar%",
            "%$buscar%",
            "%$buscar%"
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

   public function deleteUserByDoc($numDocum)
{
    try {
        $query = "DELETE FROM usuario WHERE numDocum = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$numDocum]);
        return true;

    } catch (PDOException $e) {

        if ($e->getCode() == "23000") {
            return "foreign_error"; 
        }

        return false;
    }
}

}
