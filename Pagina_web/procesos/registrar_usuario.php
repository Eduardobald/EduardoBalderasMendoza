<?php

session_start();

require_once '../clases/Usuario.php';

$nombre = trim($_POST['nombre']);
$correo = trim($_POST['correo']);
$usuario = trim($_POST['usuario']);
$password = $_POST['password'];
$confirmar = $_POST['confirmar_password'];

if(empty($nombre) || empty($correo) || empty($usuario) || empty($password) || empty($confirmar)){
    $_SESSION['error'] = "Todos los campos son obligatorios";
    header("Location: ../registro.php");
    exit;
}

if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
    $_SESSION['error'] = "El correo no tiene un formato válido";
    header("Location: ../registro.php");
    exit;
}

if(strlen($password) < 8){
    $_SESSION['error'] = "La contraseña debe tener mínimo 8 caracteres";
    header("Location: ../registro.php");
    exit;
}

if($password !== $confirmar){
    $_SESSION['error'] = "Las contraseñas no coinciden";
    header("Location: ../registro.php");
    exit;
}

$usuarioObj = new Usuario();

if($usuarioObj->existeUsuario($usuario, $correo)){
    $_SESSION['error'] = "El usuario o correo ya está registrado";
    header("Location: ../registro.php");
    exit;
}

$resultado = $usuarioObj->registrar($nombre, $correo, $usuario, $password);

if($resultado){
    $_SESSION['success'] = "Usuario registrado correctamente";
    header("Location: ../login.php");
    exit;
}else{
    $_SESSION['error'] = "Error al registrar usuario";
    header("Location: ../registro.php");
    exit;
}