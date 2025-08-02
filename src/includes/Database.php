<?php
include(__DIR__ . '/../config/database.php');
class Database {
    private $schema;
    private $host = 'db';
    private $db_name = 'empleados_db';
    private $username = 'empleados_user';
    private $password = 'password';
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->schema = new DatabaseSchema($this->conn);
            $this->schema->createTables();
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
        }
        return $this->conn;
    }

    public function closeConnection() {
        $this->conn = null;
    }
}
?>