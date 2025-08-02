<?php
class Rol {
    public $id;
    public $nombre;
    public $table_name = "roles";
    private $conn; 

    public function __construct($db) {
        $this->conn = $db;
    }

    public function get_roles() {
        try {
            $query = "SELECT * FROM " . $this->table_name;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            if($stmt->rowCount() > 0) {
                $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $roles;
            }
            return [];    
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
        }
    }

    public function get_roles_by_empleado($empleado_id) {
        try {
            $query = "SELECT r.id, r.nombre from  ". $this->table_name . " r join empleado_rol e on r.id = e.rol_id WHERE e.empleado_id = :empleado_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":empleado_id", $empleado_id);
            $stmt->execute();
            if($stmt->rowCount() > 0) {
                $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $roles;
            }
            return [];    
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
        }
    }

    // implementa la lógica para insertar roles a los empleados
    public function insertar_roles_empleado($empleado_id, $roles) {
        try {
            $query = "INSERT INTO empleado_rol (empleado_id, rol_id) VALUES (:empleado_id, :rol_id)";
            $stmt = $this->conn->prepare($query);
            foreach ($roles as $rol_id) {
                $stmt->bindParam(":empleado_id", $empleado_id);
                $stmt->bindParam(":rol_id", $rol_id);
                $stmt->execute();
            }
            return true;
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
            return false;
        }
    }
}