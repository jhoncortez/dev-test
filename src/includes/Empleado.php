<?php

include(__DIR__ . '/Rol.php');
class Empleado {
    private $conn;
    private $table_name = "empleados";

    public $id;
    public $nombre;
    public $email;
    public $sexo;
    public $area_id;
    public $boletin;
    public $descripcion;
    public $roles = [];
    private $roles_obj = [];

    public function __construct($db) {
        $this->conn = $db;
        $this->roles_obj = new Rol($db);
    }

    public function get_empleadoById($id) {
        try {
            // Implementa la logica para obtener un empleado por su ID
            $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->execute();
            if($stmt->rowCount() > 0) {
                $empleado = $stmt->fetch(PDO::FETCH_ASSOC);
                $this->id = $empleado['id'];
                $this->roles = $this->roles_obj->get_roles_by_empleado($id);
                if(!empty($this->roles)) {
                    foreach ($this->roles as $key => $rol) {
                        $empleado['roles'][$key] = $rol['id'];
                    }   
                }
                return $empleado;
            }
            return [];
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
            return [];
        }
    }

    public function get_empleados() {
        try {
            // Implementa la logica para obtener todos los empleados
            $query = "SELECT empleados.id, empleados.nombre, empleados.email, empleados.sexo, empleados.area_id, empleados.boletin, empleados.descripcion, a.id as area_id, a.nombre as area FROM " . $this->table_name . " join areas a on empleados.area_id = a.id ORDER BY id DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            if($stmt->rowCount() > 0) {
                $empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($empleados as $key => $empleado) {
                    $this->roles = $this->roles_obj->get_roles_by_empleado($empleado['id']);
                    $empleados[$key]['roles'] = $this->roles;
                }
                return $empleados;
            }
            return [];
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
            return [];
        }
        
    }

    // Métodos CRUD (create, read, update, delete)...
    public function create() {
        try {
            // Implementa la logica para crear un empleado
            $query = "INSERT INTO " . $this->table_name . " (nombre, email, sexo, area_id, boletin, descripcion) VALUES (:nombre, :email, :sexo, :area_id, :boletin, :descripcion)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":nombre", $this->nombre);
            $stmt->bindParam(":email", $this->email);
            $stmt->bindParam(":sexo", $this->sexo);
            $stmt->bindParam(":area_id", $this->area_id);
            $stmt->bindParam(":boletin", $this->boletin);
            $stmt->bindParam(":descripcion", $this->descripcion);
            $stmt->execute();
            if($stmt->rowCount() > 0) {
                $this->id = $this->conn->lastInsertId();
                $this->roles_obj->insertar_roles_empleado($this->id, $this->roles);
                return true;
            }
            return false;
            // return $this->conn->lastInsertId();
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
            return false;
        }
    }

    public function update() {
        try {
            // Implementa la logica para actualizar un empleado
            $query = "UPDATE " . $this->table_name . " SET nombre = :nombre, sexo = :sexo, area_id = :area_id, boletin = :boletin, descripcion = :descripcion WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $this->id);
            $stmt->bindParam(":nombre", $this->nombre);
            // $stmt->bindParam(":email", $this->email);
            $stmt->bindParam(":sexo", $this->sexo);
            $stmt->bindParam(":area_id", $this->area_id);
            $stmt->bindParam(":boletin", $this->boletin);
            $stmt->bindParam(":descripcion", $this->descripcion);
            $stmt->execute();
            if($stmt->rowCount() > 0) {
                return true;
            }
            return false;
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
            return false;
        }
    }

    public function delete() {
        try {
            // Implementa la logica para eliminar un empleado
            $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $this->id);
            $stmt->execute();
            if($stmt->rowCount() > 0) {
                return true;
            }
            return false;
        } catch(PDOException $exception) {
            // echo "Error de conexión: " . $exception->getMessage();
            return false;
        }
    }
}
?>