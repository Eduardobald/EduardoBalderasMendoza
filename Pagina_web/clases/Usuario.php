<?php

require_once 'Conexion.php';

class Usuario
{
    private $db;

    public function __construct()
    {
        $conexion = new Conexion();
        $this->db = $conexion->conectar();
    }

    public function existeUsuario($usuario, $correo)
    {
        $sql = "SELECT id FROM usuarios 
                WHERE usuario = :usuario 
                OR correo = :correo 
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':usuario' => $usuario,
            ':correo' => $correo
        ]);

        return $stmt->rowCount() > 0;
    }

    public function registrar($nombre, $correo, $usuario, $password)
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios
                (nombre, correo, usuario, password)
                VALUES
                (:nombre, :correo, :usuario, :password)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nombre' => $nombre,
            ':correo' => $correo,
            ':usuario' => $usuario,
            ':password' => $passwordHash
        ]);
    }
}