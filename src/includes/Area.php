<?php

class Area {
    public $id;
    public $nombre;
    public $table_name = "areas";
    private $conn; 

    public function __construct($db) {
        $this->conn = $db;
    }

    public function get_areas() {
        try {
            $query = "SELECT * FROM " . $this->table_name;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            if($stmt->rowCount() > 0) {
                $areas = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $areas;
            }
            return [];    
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
        }
    }
    // public get_areas_by_empleado($empleado_id) {
    //     try {
    //         $query = "SELECT r.id, r.nombre from  ". $this->table_name . " r join empleado_rol e on r.id = e.rol_id WHERE e.empleado_id = :empleado_id";
    //         $stmt = $this->conn->prepare($query);
    //         $stmt->bindParam(":empleado_id", $empleado_id);
    //         $stmt->execute();
    //         if($stmt->rowCount() > 0) {
    //             $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    //             return $roles;
    //         }
    //         return [];    
    //     } catch(PDOException $exception) {
    //         echo "Error de conexión: " . $exception->getMessage();
    //     }
    // }
}