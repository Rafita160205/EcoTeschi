<header class="topbar">
    <button class="menu-btn" onclick="toggleSidebar()" aria-label="Abrir menú">☰</button>
    <div class="topbar-copy">
        <span>EcoTESCHI</span>
        <h1><?= h($page_title ?? 'EcoTESCHI') ?></h1>
        <p>Plataforma universitaria para campañas ambientales</p>
    </div>
    <div class="top-user">
        <img src="assets/img/mascota.png" alt="Mascota EcoTESCHI">
        <div>
            <span><?= h($user['nombre'] ?? 'Usuario') ?></span>
            <small><?= h($user['nivel'] ?? 'Semilla') ?></small>
        </div>
    </div>
</header>
<?php show_flash(); ?>
