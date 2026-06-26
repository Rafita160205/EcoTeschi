<?php
require_once 'includes/auth.php';
$page_title = 'Bienvenida';
include 'includes/header.php';
unset($_SESSION['show_welcome']);
?>
<main class="welcome-screen">
    <div class="welcome-card reveal">
        <img src="assets/img/logo-teschi.png" alt="Logo TESCHI" class="welcome-logo">
        <img src="assets/img/mascota.png" alt="Mascota EcoTESCHI" class="welcome-mascot pulse">
        <span class="pill">Acceso exitoso</span>
        <h1>Bienvenido a EcoTESCHI, <?= h(explode(' ', $user['nombre'])[0]) ?></h1>
        <p>Tu participación transforma el campus. Prepárate para dejar tu huella verde.</p>
        <div class="loader"><span></span></div>
        <a href="dashboard.php" class="btn primary">Entrar al panel</a>
    </div>
</main>
<script>setTimeout(function(){ window.location.href = 'dashboard.php'; }, 2600);</script>
<?php include 'includes/footer.php'; ?>
