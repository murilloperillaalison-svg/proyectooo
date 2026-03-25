<?php

class usermodel {

    private $conn;
    private $table_name = "usuario";

    public function __construct($db) {
        $this->conn = $db;

        // Configuración segura de PDO
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    /* =====================================================
       🔹 OBTENER USUARIOS (BÁSICO)
    ===================================================== */
    public function getUsuarios() {

    

        $sql = "SELECT numDocum, NombreCompleto FROM {$this->table_name}";  
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /* =====================================================
       🔹 INSERTAR USUARIO (CON HASH SEGURO)
    ===================================================== */
    public function insertuser($NombreCompleto, $correo, $telefono, $direccion,
                               $pass, $idTipoDocum, $idCargo, $numDocum)
    {
        try {

            // Validar documento duplicado
            if ($this->existeDocumento($numDocum)) {
                return "duplicado";
            }

            // Validar correo duplicado
            if ($this->existeCorreo($correo)) {
                return "correo_duplicado";
            }

            // 🔐 Generar hash seguro
            $passHash = password_hash($pass, PASSWORD_DEFAULT);

            $query = "INSERT INTO {$this->table_name}
                      (NombreCompleto, correo, telefono, direccion, pass, idTipoDocum, idCargo, numDocum)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $this->conn->prepare($query);

            $stmt->execute([
                $NombreCompleto,
                $correo,
                $telefono,
                $direccion,
                $passHash,
                $idTipoDocum,
                $idCargo,
                $numDocum
            ]);

            return "ok";

        } catch (PDOException $e) {
            error_log("Error insertuser: " . $e->getMessage());
            return "error";
        }
    }

    /* =====================================================
       🔐 LOGIN SEGURO
    ===================================================== */
    public function login($correo, $pass) {

        try {

            $query = "SELECT * FROM {$this->table_name} WHERE correo = ? LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$correo]);

            $usuario = $stmt->fetch();

            if (!$usuario) {
                return false;
            }

            // Verificar contraseña con hash
            if (!password_verify($pass, $usuario['pass'])) {
                return false;
            }

            // Rehash automático si el algoritmo cambia
            if (password_needs_rehash($usuario['pass'], PASSWORD_DEFAULT)) {

                $nuevoHash = password_hash($pass, PASSWORD_DEFAULT);

                $update = "UPDATE {$this->table_name} SET pass = ? WHERE numDocum = ?";
                $stmtUpdate = $this->conn->prepare($update);
                $stmtUpdate->execute([$nuevoHash, $usuario['numDocum']]);
            }

            return $usuario;

        } catch (PDOException $e) {
            error_log("Error login: " . $e->getMessage());
            return false;
        }
    }

    /* =====================================================
       🔹 OBTENER CARGOS
    ===================================================== */
    public function getCargos(){

        $sql = "SELECT * FROM cargo";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /* =====================================================
       🔹 LISTAR USUARIOS (CON JOIN)
    ===================================================== */
   public function getuser() {

    $query = "SELECT 
                u.*,
                td.tipoDocum AS TipoDocum,
                c.cargo AS NombreCargo
              FROM usuario u
              INNER JOIN tipo_documento td 
                    ON u.idTipoDocum = td.idTipoDocum
              INNER JOIN cargo c
                    ON u.idCargo = c.idCargo
              WHERE u.estado = 1
              ORDER BY u.NombreCompleto ASC";

    $stmt = $this->conn->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll();
}

    /* =====================================================
       🔹 VALIDAR DOCUMENTO DUPLICADO
    ===================================================== */
    public function existeDocumento($numDocum) {

        $query = "SELECT 1 FROM {$this->table_name} WHERE numDocum = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$numDocum]);

        return $stmt->fetch() ? true : false;
    }

    /* =====================================================
       🔹 VALIDAR CORREO DUPLICADO
    ===================================================== */
    public function existeCorreo($correo) {

        $query = "SELECT 1 FROM {$this->table_name} WHERE correo = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$correo]);

        return $stmt->fetch() ? true : false;
    }

    /* =====================================================
       🔹 BUSCAR USUARIO
    ===================================================== */
    public function buscarUsuario($buscar) {

    $query = "SELECT 
                u.*,
                td.tipoDocum AS TipoDocum,
                c.cargo AS NombreCargo
              FROM usuario u
              INNER JOIN tipo_documento td 
                    ON u.idTipoDocum = td.idTipoDocum
              INNER JOIN cargo c
                    ON u.idCargo = c.idCargo
              WHERE u.estado = 1
                AND (
                    u.NombreCompleto LIKE ?
                    OR u.correo LIKE ?
                    OR u.numDocum LIKE ?
                )";

    $stmt = $this->conn->prepare($query);

    $buscar = "%{$buscar}%";

    $stmt->execute([$buscar, $buscar, $buscar]);

    return $stmt->fetchAll();
}
/* =====================================================
       🔹 Desactivar USUARIO
    ===================================================== */
    public function desactivarUsuario($numDocum)
        {
            $query = "UPDATE {$this->table_name} SET estado = 0 WHERE numDocum = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$numDocum]);
        }
    /* =====================================================
       🔹 ELIMINAR USUARIO
    ===================================================== */
    public function deleteUserByDoc($numDocum)
{
    try {
        $query = "UPDATE {$this->table_name} SET estado = 0 WHERE numDocum = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$numDocum]);

        return $stmt->rowCount() > 0;

    } catch (PDOException $e) {
        error_log("Error deleteUser: " . $e->getMessage());
        return false;
    }
}

    /* =====================================================
       🔹 OBTENER USUARIO POR ID
    ===================================================== */
    public function getUserById($id) {

        $query = "SELECT * FROM {$this->table_name} WHERE numDocum = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    /* =====================================================
       🔹 ACTUALIZAR USUARIO (SIN CAMBIAR PASS)
    ===================================================== */
    public function updateUser($NombreCompleto, $correo, $telefono, $direccion,
                               $idTipoDocum, $idCargo, $numDocumActual, $numDocumNuevo) {

        try {

            $query = "UPDATE {$this->table_name} SET 
                        NombreCompleto = ?, 
                        correo = ?, 
                        telefono = ?, 
                        direccion = ?, 
                        idTipoDocum = ?, 
                        idCargo = ?, 
                        numDocum = ?
                      WHERE numDocum = ?";

            $stmt = $this->conn->prepare($query);

            return $stmt->execute([
                $NombreCompleto,
                $correo,
                $telefono,
                $direccion,
                $idTipoDocum,
                $idCargo,
                $numDocumNuevo,
                $numDocumActual
            ]);

        } catch (PDOException $e) {
            error_log("Error updateUser: " . $e->getMessage());
            return false;
        }
    }

    /* =====================================================
       🔹 TIPOS DE DOCUMENTO
    ===================================================== */
    public function getTipoDocumento() {

        $query = "SELECT * FROM tipo_documento";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
