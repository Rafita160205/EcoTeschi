<?php
$current = basename($_SERVER['PHP_SELF']);
$menuItems = [
    ['file' => 'dashboard.php', 'icon' => '🏠', 'label' => 'Inicio'],
    ['file' => 'campaigns.php', 'icon' => '🌿', 'label' => 'Campañas activas'],
    ['file' => 'my-registrations.php', 'icon' => '📋', 'label' => 'Mis inscripciones'],
    ['file' => 'my-footprint.php', 'icon' => '👣', 'label' => 'Mi huella verde'],
    ['file' => 'points.php', 'icon' => '🏆', 'label' => 'EcoPuntos y logros'],
    ['file' => 'ranking.php', 'icon' => '📈', 'label' => 'Ranking verde'],
    ['file' => 'results.php', 'icon' => '📊', 'label' => 'Impacto por campaña'],
    ['file' => 'mapa-campus.php', 'icon' => '🗺️', 'label' => 'Mapa verde TESCHI'],
    ['file' => 'profile.php', 'icon' => '👤', 'label' => 'Mi perfil'],
];
?>
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="brand-images">
            <img src="assets/img/logo-teschi.png" alt="Logo TESCHI" class="brand-logo">
            <img src="assets/img/mascota.png" alt="Mascota EcoTESCHI" class="brand-mascot">
        </div>
        <div>
            <h2>EcoTESCHI</h2>
            <p>Sustentabilidad y Medio Ambiente</p>
        </div>
    </div>

    <div class="sidebar-message">
        <b>Guía verde</b>
        <span>Organiza, participa y deja tu huella en el campus.</span>
    </div>

    <nav class="nav-menu">
        <?php foreach ($menuItems as $item): ?>
            <a class="nav-link <?= $current === $item['file'] ? 'active' : '' ?>" href="<?= h($item['file']) ?>">
                <span><?= $item['icon'] ?></span> <?= h($item['label']) ?>
            </a>
        <?php endforeach; ?>
        <?php if (in_array($_SESSION['rol'] ?? '', ['admin', 'organizador'], true)): ?>
            <div class="nav-divider"></div>
            <a class="nav-link <?= $current === 'admin.php' ? 'active' : '' ?>" href="admin.php"><span>🛠️</span> Panel admin</a>
            <a class="nav-link <?= $current === 'attendance.php' ? 'active' : '' ?>" href="attendance.php"><span>✅</span> Control de asistencia</a>
        <?php endif; ?>
        <div class="nav-divider"></div>
        <button class="nav-link nav-button" type="button" id="themeToggle"><span>🌓</span> Cambiar tema</button>
        <a class="nav-link logout" href="logout.php"><span>🚪</span> Cerrar sesión</a>
    </nav>
</aside>
<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>
