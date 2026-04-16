<?php
class Database {
    private $host = "127.0.0.1";
    private $db_name = "copa_db";
    private $username = "root";
    private $password = "alunolab"; 
   private $port = "3306"; 
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Erro: " . $e->getMessage());
        }
        return $this->conn;
    }
}