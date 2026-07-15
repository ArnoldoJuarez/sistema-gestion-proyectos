<?php
require_once __DIR__ . '/../config/database.php'; // ✅ RUTA CORREGIDA

class ComentarioModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // 🔹 Listar todos los comentarios
    public function listar_comentarios() {
        try {
            $sql = "SELECT c.id, c.contenido, c.fecha_creacion, 
                           u.nombre AS usuario_nombre, 
                           t.titulo AS tarea_titulo
                    FROM comentarios c
                    LEFT JOIN usuarios u ON c.usuario_id = u.id
                    LEFT JOIN tareas t ON c.tarea_id = t.id
                    ORDER BY c.fecha_creacion DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return ['status' => true, 'data' => $data];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    // 🔹 Crear un nuevo comentario
    public function crear_comentario($contenido, $tarea_id, $usuario_id) {
        try {
            $sql = "INSERT INTO comentarios (contenido, tarea_id, usuario_id)
                    VALUES (?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$contenido, $tarea_id, $usuario_id]);
            return ['status' => true, 'message' => 'Comentario creado correctamente'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    // 🔹 Obtener un comentario por su ID
    public function obtener_comentario($id) {
        try {
            $sql = "SELECT * FROM comentarios WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$id]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            return ['status' => true, 'data' => $data];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    // 🔹 Actualizar comentario
    public function actualizar_comentario($id, $contenido) {
        try {
            $sql = "UPDATE comentarios SET contenido = ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$contenido, $id]);
            return ['status' => true, 'message' => 'Comentario actualizado correctamente'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    // 🔹 Eliminar comentario
    public function eliminar_comentario($id) {
        try {
            $sql = "DELETE FROM comentarios WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$id]);
            return ['status' => true, 'message' => 'Comentario eliminado correctamente'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    // 🔹 Obtener comentarios de un usuario
    public function obtener_comentarios_por_usuario($usuario_id) {
        try {
            $sql = "SELECT c.id, c.contenido, c.fecha_creacion,
                           t.titulo AS tarea_titulo
                    FROM comentarios c
                    INNER JOIN tareas t ON c.tarea_id = t.id
                    WHERE c.usuario_id = ?
                    ORDER BY c.fecha_creacion DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$usuario_id]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return ['status' => true, 'data' => $data];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    // 🔹 Obtener comentarios de una tarea
    public function obtener_comentarios_por_tarea($tarea_id) {
        try {
            $sql = "SELECT c.id, c.contenido, c.fecha_creacion,
                           u.nombre AS usuario_nombre
                    FROM comentarios c
                    INNER JOIN usuarios u ON c.usuario_id = u.id
                    WHERE c.tarea_id = ?
                    ORDER BY c.fecha_creacion DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$tarea_id]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return ['status' => true, 'data' => $data];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    // 🔹 Verificar si un comentario pertenece a un usuario (seguridad)
    public function pertenece_a_usuario($comentario_id, $usuario_id) {
        try {
            $sql = "SELECT COUNT(*) FROM comentarios 
                    WHERE id = ? AND usuario_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$comentario_id, $usuario_id]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }

    // 🔹 (Opcional) Obtener los últimos N comentarios
    public function obtener_ultimos_comentarios($limite = 5) {
        try {
            $sql = "SELECT c.id, c.contenido, c.fecha_creacion, 
                           u.nombre AS usuario_nombre, 
                           t.titulo AS tarea_titulo
                    FROM comentarios c
                    LEFT JOIN usuarios u ON c.usuario_id = u.id
                    LEFT JOIN tareas t ON c.tarea_id = t.id
                    ORDER BY c.fecha_creacion DESC
                    LIMIT ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(1, $limite, PDO::PARAM_INT);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return ['status' => true, 'data' => $data];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
?>
