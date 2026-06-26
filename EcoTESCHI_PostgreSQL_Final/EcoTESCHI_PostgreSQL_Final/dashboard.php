<?php
require_once 'includes/auth.php';
$page_title = 'Panel principal';
$user = current_user();
$stats = dashboard_stats_for_user($user['id']);
$campaigns = array_values(array_filter(all_campaigns(), fn($c) => ($c['estado'] ?? '') === 'Activa'));
usort($campaigns, fn($a,$b) => strcmp($a['fecha'] . $a['hora'], $b['fecha'] . $b['hora']));
$campaigns = array_slice($campaigns, 0, 3);
$history = attended_history($user['id'], 4);
$progress = next_level_info($user['puntos']);
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<div class="main-content">
    <?php include 'includes/topbar.php'; ?>
    <section class="hero dashboard-hero reveal">
        <div>
            <span class="pill white">Demo sin base de datos</span>
            <h2>Tu participación transforma el campus</h2>
            <p>Gestiona campañas ambientales, suma EcoPuntos y construye tu historial de voluntariado.</p>
            <div class="hero-actions"><a href="campaigns.php" class="btn light">Ver campañas</a><a href="my-footprint.php" class="btn ghost-light">Mi huella verde</a></div>
        </div>
        <img src="assets/img/mascota.png" alt="Mascota EcoTESCHI" class="hero-mascot">
    </section>
    <section class="cards stat-grid reveal delay-1">
        <article class="stat-card"><span>🏆</span><h3>Puntos acumulados</h3><p><?= h($user['puntos']) ?></p></article>
        <article class="stat-card"><span>🌿</span><h3>Campañas activas</h3><p><?= h($stats['campanas_activas']) ?></p></article>
        <article class="stat-card"><span>✅</span><h3>Asistencias confirmadas</h3><p><?= h($stats['mis_asistencias']) ?></p></article>
        <article class="stat-card"><span>📈</span><h3>Ranking verde</h3><p><?= h($stats['ranking']) ?></p></article>
    </section>
    <section class="two-col">
        <div class="panel reveal delay-2">
            <div class="section-head"><h2>Progreso ecológico</h2><a href="points.php">Ver logros</a></div>
            <p class="muted">Nivel actual: <b><?= h($user['nivel']) ?></b></p>
            <div class="progress-wrap"><div class="progress-bar" style="width: <?= h($progress['percent']) ?>%"></div></div>
            <p class="muted">Te faltan <?= h($progress['missing']) ?> puntos para llegar a <?= h($progress['next']) ?>.</p>
        </div>
        <div class="panel mascot-tip reveal delay-2">
            <img src="assets/img/mascota.png" alt="Mascota">
            <div><h2>Guía verde</h2><p>Hoy puedes inscribirte a una campaña de PET, tapitas o limpieza y avanzar en tu Huella Verde.</p></div>
        </div>
    </section>
    <section class="two-col large-left">
        <div class="panel reveal delay-3">
            <div class="section-head"><h2>Campañas destacadas</h2><a href="campaigns.php">Ver todas</a></div>
            <div class="campaign-list compact">
                <?php foreach($campaigns as $c): ?>
                <div class="campaign-row">
                    <div><span class="tag"><?= h($c['categoria']) ?></span><h3><?= h($c['titulo']) ?></h3><p><?= h($c['fecha']) ?> · <?= h($c['lugar']) ?></p></div>
                    <a class="btn small primary" href="campaign-detail.php?id=<?= h($c['id']) ?>">Ver</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="panel reveal delay-3">
            <div class="section-head"><h2>Actividad reciente</h2><a href="my-footprint.php">Historial</a></div>
            <div class="timeline">
                <?php foreach($history as $item): ?>
                <div class="timeline-item"><b><?= h($item['titulo']) ?></b><span><?= h($item['categoria']) ?> · +<?= h($item['puntos_otorgados']) ?> pts</span></div>
                <?php endforeach; ?>
                <?php if(!$history): ?><p class="muted">Todavía no tienes asistencias confirmadas.</p><?php endif; ?>
            </div>
        </div>
    </section>
</div>
<?php include 'includes/footer.php'; ?>
