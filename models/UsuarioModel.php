<?php
require_once '../config/Database.php';

class UsuarioModel
{
    private $conn;
    private $table = "usuarios";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    // UsuarioModel.php
    public function registrar($nombre, $email, $password, $rol = 'cliente')
    {
        $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            return ['status' => false, 'message' => 'El email ya está registrado'];
        }

        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        $query = "INSERT INTO usuarios (nombre, email, password, rol)
              VALUES (:nombre, :email, :password, :rol)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $passwordHash);
        $stmt->bindParam(':rol', $rol);

        if ($stmt->execute()) {
            return ['status' => true, 'message' => 'Usuario registrado correctamente'];
        } else {
            return ['status' => false, 'message' => 'Error al registrar el usuario'];
        }
    }
}
