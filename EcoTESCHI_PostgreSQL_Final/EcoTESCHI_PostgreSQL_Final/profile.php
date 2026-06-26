<?php
require_once 'includes/auth.php';
$page_title = 'Mi perfil';
$history = attended_history($user['id']);
$progress = next_level_info($user['puntos']);
$avatar = $user['avatar_animal'] ?? '🐝';
include 'includes/header.php'; include 'includes/sidebar.php';
?>
<div class="main-content profile-options-page">
<?php include 'includes/topbar.php'; ?>
<section class="profile-hero xbox-profile reveal">
    <div class="xbox-avatar"><span><?= h($avatar) ?></span></div>
    <div>
        <span class="pill">Perfil del usuario</span>
        <h2><?= h($user['nombre']) ?></h2>
        <p class="muted"><?= h($user['matricula']) ?> · <?= h($user['carrera']) ?> · <?= h($user['nivel']) ?></p>
        <div class="progress-wrap mini"><div class="progress-bar" style="width: <?= h($progress['percent']) ?>%"></div></div>
    </div>
</section>

<section class="profile-action-grid reveal delay-1">
    <a href="edit-profile.php" class="profile-action-card">
        <span>🎮</span><h3>Editar perfil</h3><p>Cambia tus datos y elige tu mini avatar de animalito estilo jugador.</p><b>Entrar →</b>
    </a>
    <a href="security.php" class="profile-action-card">
        <span>🔐</span><h3>Seguridad</h3><p>Actualiza tu contraseña y revisa recomendaciones para proteger tu cuenta.</p><b>Revisar →</b>
    </a>
    <a href="my-footprint.php" class="profile-action-card featured">
        <span>🌎</span><h3>Portafolio ambiental</h3><p>Consulta tu historial, impacto, logros, campañas y evidencia de participación.</p><b>Ver huella →</b>
    </a>
</section>

<section class="stat-grid reveal delay-2">
    <article class="stat-card"><span>🏆</span><h3>EcoPuntos</h3><p><?= h($user['puntos']) ?></p></article>
    <article class="stat-card"><span>✅</span><h3>Campañas completadas</h3><p><?= h(count($history)) ?></p></article>
    <article class="stat-card"><span>🌿</span><h3>Nivel actual</h3><p style="font-size:24px"><?= h($user['nivel']) ?></p></article>
    <article class="stat-card"><span>🎓</span><h3>Semestre</h3><p><?= h($user['semestre']) ?></p></article>
</section>
</div>
<?php include 'includes/footer.php'; ?>
