<?php 
class DatabaseSchema {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function createTables() {
        $sql = file_get_contents(__DIR__ . '/../database/schema.sql');
        $stmt = $this->conn->prepare($sql);
        try {
            $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() !== '42S01') { // 42S01 es el código de error para "Table already exists"
                throw $e;
            }
        }
    }
}

?>