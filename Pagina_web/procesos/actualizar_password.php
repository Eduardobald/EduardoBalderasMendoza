<?php

session_start();

require_once '../clases/Conexion.php';

$usuario = trim($_POST['usuario']);
$password = trim($_POST['password']);

if(empty($usuario) || empty($password)){
    $_SESSION['error'] = "Todos los campos son obligatorios.";
    header("Location: ../recuperar_password.php");
    exit;
}

if(strlen($password) < 8){
    $_SESSION['error'] = "La contraseña debe tener mínimo 8 caracteres.";
    header("Location: ../recuperar_password.php");
    exit;
}

$conexionObj = new Conexion();
$conexion = $conexionObj->conectar();

$sql = "SELECT id FROM usuarios WHERE usuario = :usuario LIMIT 1";

$stmt = $conexion->prepare($sql);
$stmt->execute([
    ':usuario' => $usuario
]);

if($stmt->rowCount() > 0){

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $update = $conexion->prepare(
        "UPDATE usuarios
         SET password = :password
         WHERE usuario = :usuario"
    );

    $update->execute([
        ':password' => $passwordHash,
        ':usuario' => $usuario
    ]);

    $_SESSION['success'] = "Contraseña actualizada correctamente.";

}else{
    $_SESSION['error'] = "El usuario no existe.";
}

header("Location: ../login.php");
exit;