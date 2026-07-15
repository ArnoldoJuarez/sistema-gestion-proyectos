<?php
require_once __DIR__ . '/../config/database.php';


class ProyectoModel
{
    private $conn;
    private $table = "proyectos";

    // Constructor
    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Método corregido
    public function registrar_proyecto($nombre, $descripcion, $usuario_id)
    {
        try {
            $query = "INSERT INTO " . $this->table . " (nombre, descripcion, usuario_id, fecha_creacion) 
                  VALUES (:nombre, :descripcion, :usuario_id, NOW())";

            $stm = $this->conn->prepare($query);
            $stm->bindParam(':nombre', $nombre);
            $stm->bindParam(':descripcion', $descripcion);
            $stm->bindParam(':usuario_id', $usuario_id);

            $stm->execute();

            return [
                'status' => true,
                'message' => 'Proyecto registrado correctamente',
                'id' => $this->conn->lastInsertId()
            ];
        } catch (PDOException $e) {
            return [
                'status' => false,
                'message' => 'Error al registrar proyecto: ' . $e->getMessage()
            ];
        }
    }
    //listar proyectos
    public function listar_proyectos_por_usuario($usuario_id)
    {
        $sql = "SELECT * FROM proyectos WHERE usuario_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //eliminar
    public function eliminar_proyecto($proyecto_id, $usuario_id)
    {
        $sql = "DELETE FROM proyectos WHERE id = :id AND usuario_id = :usuario_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $proyecto_id);
        $stmt->bindParam(':usuario_id', $usuario_id);

        if ($stmt->execute()) {
            return ['status' => true, 'message' => 'Proyecto eliminado'];
        } else {
            return ['status' => false, 'message' => 'Error al eliminar proyecto'];
        }
    }


    // MÉTODO NUEVO: Actualizar proyecto
    public function actualizar_proyecto($proyecto_id, $usuario_id, $nombre, $descripcion)
    {
        try {
            // Verificar que el proyecto existe y pertenece al usuario
            $verificar_sql = "SELECT id FROM proyectos WHERE id = :id AND usuario_id = :usuario_id";
            $verificar_stmt = $this->conn->prepare($verificar_sql);
            $verificar_stmt->bindParam(':id', $proyecto_id);
            $verificar_stmt->bindParam(':usuario_id', $usuario_id);
            $verificar_stmt->execute();

            if ($verificar_stmt->rowCount() === 0) {
                return [
                    'status' => false,
                    'message' => 'Proyecto no encontrado o no tienes permisos para editarlo'
                ];
            }

            // Actualizar el proyecto
            $sql = "UPDATE proyectos 
                    SET nombre = :nombre, descripcion = :descripcion, fecha_actualizacion = NOW() 
                    WHERE id = :id AND usuario_id = :usuario_id";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $proyecto_id);
            $stmt->bindParam(':usuario_id', $usuario_id);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':descripcion', $descripcion);

            if ($stmt->execute()) {
                return [
                    'status' => true,
                    'message' => 'Proyecto actualizado correctamente'
                ];
            } else {
                return [
                    'status' => false,
                    'message' => 'Error al actualizar proyecto'
                ];
            }
        } catch (PDOException $e) {
            return [
                'status' => false,
                'message' => 'Error al actualizar proyecto: ' . $e->getMessage()
            ];
        }
    }

    // MÉTODO NUEVO: Obtener proyecto específico
    public function obtener_proyecto($proyecto_id, $usuario_id)
    {
        try {
            $sql = "SELECT * FROM proyectos WHERE id = :id AND usuario_id = :usuario_id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $proyecto_id);
            $stmt->bindParam(':usuario_id', $usuario_id);
            $stmt->execute();

            $proyecto = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($proyecto) {
                return [
                    'status' => true,
                    'data' => $proyecto
                ];
            } else {
                return [
                    'status' => false,
                    'message' => 'Proyecto no encontrado'
                ];
            }
        } catch (PDOException $e) {
            return [
                'status' => false,
                'message' => 'Error al obtener proyecto: ' . $e->getMessage()
            ];
        }
    }

    public function obtenerProyectosPorUsuario($usuario_id) {
        $query = "SELECT id, nombre FROM {$this->table} WHERE usuario_id = :usuario_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
 

    public function obtenerPorId($proyecto_id) {
        $query = "SELECT id, nombre FROM {$this->table} WHERE id = :proyecto_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':proyecto_id', $proyecto_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


}
