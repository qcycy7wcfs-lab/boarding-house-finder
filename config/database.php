<?php
class Database {
    private $host = "sql312.infinityfree.com";
    private $db_name = "if0_40274558_SQL321";
    private $username = "if0_40274558";
    private $password = "gErman112233"; 
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            error_log("Database Connection Error: " . $exception->getMessage());
            throw new Exception("Database connection failed. Please check the error logs.");
        }
        return $this->conn;
    }
}
?>