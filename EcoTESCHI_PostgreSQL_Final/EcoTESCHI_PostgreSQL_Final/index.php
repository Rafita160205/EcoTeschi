<?php
require_once 'includes/init.php';
if (is_logged_in()) redirect('dashboard.php');
$page_title = 'Inicio';
include 'includes/header.php';
?>
<main class="landing landing-pro">
    <section class="landing-card reveal">
        <div class="landing-left">
            <img src="assets/img/logo-teschi.png" alt="Logo TESCHI" class="landing-logo">
            <span class="pill">TESCHI · Sustentabilidad y Medio Ambiente</span>
            <h1>Participa, suma puntos y deja evidencia de tu impacto ambiental.</h1>
            <h2>GreenTrack TESCHI transforma reciclaje, limpieza, reforestación y reportes ambientales en un sistema organizado con asistencia, logros, mapa ecológico y portafolio personal para cada alumno.</h2>
            <div class="landing-kpis">
                <span><b>♻️</b> Reciclaje medible</span>
                <span><b>✅</b> Asistencia validada</span>
                <span><b>🏆</b> Logros verdes</span>
            </div>
            <div class="landing-actions">
                <a href="login.php" class="btn primary">Iniciar sesión</a>
                <a href="register.php" class="btn secondary">Crear cuenta</a>
            </div>
        </div>
        <div class="landing-right pro-eco-card">
            <div class="impact-orbit orbit-1">PET</div>
            <div class="impact-orbit orbit-2">Tapitas</div>
            <div class="impact-orbit orbit-3">Árboles</div>
            <img src="assets/img/mascota.png" alt="Mascota EcoTESCHI" class="landing-mascot">
            <div class="floating-card fc1">♻️ PET y tapitas</div>
            <div class="floating-card fc2">🌳 Reforestación</div>
            <div class="floating-card fc3">🏆 Logros verdes</div>
            <div class="glass-score"><strong>+1,250</strong><span>EcoPuntos visibles</span></div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
