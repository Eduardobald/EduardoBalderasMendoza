<?php
require_once '../includes/verificar_sesion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>GymFit</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body class="dashboard-body">

<header class="gym-header">
    <div class="gym-logo">GymFit</div>

    <nav class="gym-menu">
        <a href="#rutinas">Rutinas</a>
        <a href="#entrenadores">Entrenadores</a>
        <a href="#ubicacion">Ubicación</a>
        <a href="#ayuda">Ayuda</a>
        <a href="error404.php">Contacto</a>
        <a href="../procesos/logout.php" class="logout">Salir</a>
    </nav>
</header>

<section class="landing-gym">
    <div class="landing-text">
        <span class="tag">Gimnasio profesional</span>
        <h1>Entrena fuerte, mejora tu salud y alcanza tus metas.</h1>
        <p>
            Bienvenido a GymFit, un espacio diseñado para mejorar tu condición física
            con rutinas, entrenadores y atención personalizada.
        </p>

        <div class="landing-buttons">
            <a href="#rutinas" class="gym-btn">Ver rutinas</a>
            <a href="#ayuda" class="gym-btn-dark">Ayuda</a>
        </div>
    </div>

    <div class="landing-panel">
        <h3>Buscar en el sitio</h3>
        <input type="text" class="gym-search" placeholder="Buscar rutinas, entrenadores, ayuda...">

        <div class="mini-info">
            <p><strong>Usuario:</strong> <?php echo $_SESSION['usuario']; ?></p>
            <p><strong>Estado:</strong> Sesión activa</p>
        </div>
    </div>
</section>

<main class="gym-container">

    <section class="section-title" id="rutinas">
        <h2>Rutinas disponibles</h2>
        <p>Elige el entrenamiento que más se adapte a tus objetivos.</p>
    </section>

    <section class="services-grid">
        <article class="service-card">
            <div class="service-icon"></div>
            <h3>Fuerza</h3>
            <p>Ejercicios con pesas para aumentar masa muscular y mejorar resistencia.</p>
        </article>

        <article class="service-card">
            <div class="service-icon"></div>
            <h3>Cardio</h3>
            <p>Rutinas para mejorar condición física, quemar grasa y fortalecer el corazón.</p>
        </article>

        <article class="service-card">
            <div class="service-icon"></div>
            <h3>Funcional</h3>
            <p>Entrenamiento dinámico con ejercicios de cuerpo completo.</p>
        </article>
    </section>

    <section class="trainers-panel" id="entrenadores">
        <div class="trainer-card-panel">
            <h2>Entrenadores</h2>
            <p>Conoce al personal que puede apoyarte en tu entrenamiento.</p>

            <details class="trainer-accordion">
                <summary>Carlos Méndez</summary>
                <p><strong>Especialidad:</strong> Fuerza y aumento de masa muscular.</p>
                <p><strong>Experiencia:</strong> 6 años entrenando a principiantes e intermedios.</p>
                <p><strong>Horario:</strong> Lunes a viernes de 7:00 AM a 2:00 PM.</p>
            </details>

            <details class="trainer-accordion">
                <summary>Laura Hernández</summary>
                <p><strong>Especialidad:</strong> Cardio y pérdida de peso.</p>
                <p><strong>Experiencia:</strong> 5 años trabajando con rutinas personalizadas.</p>
                <p><strong>Horario:</strong> Lunes a viernes de 3:00 PM a 9:00 PM.</p>
            </details>

            <details class="trainer-accordion">
                <summary>Diego Ramírez</summary>
                <p><strong>Especialidad:</strong> Entrenamiento funcional.</p>
                <p><strong>Experiencia:</strong> 4 años en clases grupales.</p>
                <p><strong>Horario:</strong> Sábados y domingos de 9:00 AM a 2:00 PM.</p>
            </details>
        </div>
    </section>

    <section class="support-section">
        <div class="support-box" id="ubicacion">
            <h3>Ubicación</h3>
            <p>Av. Principal #120, Zona Centro, Monterrey, Nuevo León.</p>
        </div>

        <div class="support-box">
            <h3>Buzón</h3>
            <p>Envía sugerencias, dudas o comentarios para mejorar el servicio.</p>

            <button class="gym-btn" onclick="abrirBuzon()">
                Abrir Buzón
            </button>
        </div>

        <div class="support-box">
            <h3>Chat</h3>
            <p>Atención rápida con un asesor para resolver dudas sobre rutinas o planes.</p>
        </div>
    </section>

    <section class="help-chat-section" id="ayuda">
        <div class="help-info">
            <h2>Centro de ayuda</h2>
            <p>
                En esta sección puedes resolver dudas básicas sobre horarios, rutinas,
                entrenadores o planes del gimnasio.
            </p>
        </div>

        <div class="chat-box">
            <div class="chat-header">
                Soporte GymFit
            </div>

            <div class="chat-body" id="chatBody">
                <div class="message bot">
                    Hola, bienvenido a GymFit. ¿En qué podemos ayudarte?
                </div>
            </div>

            <div class="chat-input">
                <input type="text" id="mensajeChat" placeholder="Escribe tu mensaje...">
                <button type="button" onclick="enviarMensaje()">Enviar</button>
            </div>
        </div>
    </section>

</main>

<div class="modal-buzon" id="modalBuzon">
    <div class="modal-content">

        <span class="cerrar" onclick="cerrarBuzon()">
            &times;
        </span>

        <h2>Buzón de Quejas y Sugerencias</h2>

        <form>
            <input type="text" class="input" placeholder="Nombre" required>

            <input type="email" class="input" placeholder="Correo electrónico" required>

            <select class="input" required>
                <option value="">Selecciona una opción</option>
                <option>Queja</option>
                <option>Sugerencia</option>
                <option>Comentario</option>
            </select>

            <textarea class="input" rows="5" placeholder="Escribe tu mensaje..." required></textarea>

            <button type="button" class="gym-btn" onclick="enviarBuzon()">
                Enviar
            </button>
        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if(isset($_SESSION['login_success'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Login exitoso',
    text: '<?php echo $_SESSION['login_success']; ?>',
    timer: 2200,
    showConfirmButton: false
});
</script>
<?php
unset($_SESSION['login_success']);
endif;
?>

<script>
function enviarMensaje(){
    let input = document.getElementById("mensajeChat");
    let chatBody = document.getElementById("chatBody");
    let mensaje = input.value.trim();

    if(mensaje === ""){
        return;
    }

    let userMsg = document.createElement("div");
    userMsg.className = "message user";
    userMsg.textContent = mensaje;
    chatBody.appendChild(userMsg);

    let botMsg = document.createElement("div");
    botMsg.className = "message bot";
    botMsg.textContent = "Gracias por tu mensaje. Un asesor de GymFit te responderá pronto.";
    chatBody.appendChild(botMsg);

    input.value = "";
    chatBody.scrollTop = chatBody.scrollHeight;
}

function abrirBuzon(){
    document.getElementById("modalBuzon").style.display = "flex";
}

function cerrarBuzon(){
    document.getElementById("modalBuzon").style.display = "none";
}

function enviarBuzon(){
    Swal.fire({
        icon:'success',
        title:'Mensaje enviado',
        text:'Tu mensaje fue enviado correctamente.',
        confirmButtonColor:'#dc2626'
    });

    document.getElementById("modalBuzon").style.display = "none";
}
</script>

</body>
</html>