<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<section class="hero">
    <div class="card">

        <h1>Crear Cuenta</h1>
        <p>Registra tus datos para acceder al sistema.</p>

        <form action="procesos/registrar_usuario.php" method="POST">

            <input class="input" type="text" name="nombre" placeholder="Nombre completo" required>

            <input class="input" type="email" name="correo" placeholder="Correo electrónico" required>

            <input class="input" type="text" name="usuario" placeholder="Nombre de usuario" required>

            <input class="input" type="password" name="password" placeholder="Contraseña" required>

            <input class="input" type="password" name="confirmar_password" placeholder="Confirmar contraseña" required>

            <button class="btn btn-primary" type="submit">
                Registrarse
            </button>

        </form>

        <br>

        <a href="login.php" class="btn btn-secondary">
            Ya tengo cuenta
        </a>

    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if(isset($_SESSION['error'])): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: '<?php echo $_SESSION['error']; ?>',
    confirmButtonColor: '#dc2626'
});
</script>
<?php
unset($_SESSION['error']);
endif;
?>

<?php if(isset($_SESSION['success'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Registro exitoso',
    text: '<?php echo $_SESSION['success']; ?>',
    confirmButtonColor: '#0f5ed7'
});
</script>
<?php
unset($_SESSION['success']);
endif;
?>

</body>
</html>