<?php
class database {
    private $host = 'localhost';
    private $db_name = 'u243468983_ferremarin';
    private $username = 'u243468983_ferremarin';
    private $password = 'Ferremarin246810.*';
    public $conn;
    
    public function getConnection() 
    {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . 
            $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }

}
?>