<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Recuperar Contraseña</title>
<link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<section class="hero">

<div class="card">

<h1>Recuperar Contraseña</h1>

<form action="procesos/actualizar_password.php" method="POST">

<input
type="text"
name="usuario"
class="input"
placeholder="Usuario"
required>

<input
type="password"
name="password"
class="input"
placeholder="Nueva contraseña"
required>

<button type="submit" class="btn btn-primary">
Actualizar contraseña
</button>

</form>

<br>

<a href="login.php" class="btn btn-secondary">
Volver al Login
</a>

</div>

</section>

</body>
</html>