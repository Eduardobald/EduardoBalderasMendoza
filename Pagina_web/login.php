<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<section class="hero">

    <div class="card">

        <h1>Iniciar Sesión</h1>

        <p>Ingresa tus credenciales para acceder.</p>

        <form action="procesos/login_usuario.php" method="POST" autocomplete="off">

    <input
        class="input"
        type="text"
        name="usuario"
        placeholder="Usuario"
        required
        autocomplete="off">

    <input
        class="input"
        type="password"
        name="password"
        placeholder="Contraseña"
        required
        autocomplete="new-password">

    <button type="submit" class="btn btn-primary">
        Ingresar
    </button>

</form>

        <br>

        <a href="registro.php" class="btn btn-secondary">
            Crear Cuenta
        </a>

        <p style="margin-top:15px;">
    <a href="recuperar_password.php">
        ¿Olvidaste tu contraseña?
    </a>
</p>

    </div>

</section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

</body>
</html>