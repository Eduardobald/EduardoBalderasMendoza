<?php

session_start();

require_once '../clases/Conexion.php';

$usuario = trim($_POST['usuario']);
$password = $_POST['password'];

if(empty($usuario) || empty($password)){
    $_SESSION['error'] = "Todos los campos son obligatorios";
    header("Location: ../login.php");
    exit;
}

$conexion = new Conexion();
$db = $conexion->conectar();

$sql = "SELECT * FROM usuarios 
        WHERE usuario = :usuario 
        AND activo = 1 
        LIMIT 1";

$stmt = $db->prepare($sql);
$stmt->execute([
    ':usuario' => $usuario
]);

$datos = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$datos){
    $_SESSION['error'] = "El usuario no existe o no está registrado";
    header("Location: ../login.php");
    exit;
}

if(!password_verify($password, $datos['password'])){
    $_SESSION['error'] = "Contraseña incorrecta";
    header("Location: ../login.php");
    exit;
}

session_regenerate_id(true);

$_SESSION['usuario_id'] = $datos['id'];
$_SESSION['usuario'] = $datos['usuario'];
$_SESSION['login_success'] = "Inicio de sesión exitoso";

$update = $db->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = :id");
$update->execute([
    ':id' => $datos['id']
]);

header("Location: ../pages/dashboard.php");
exit;