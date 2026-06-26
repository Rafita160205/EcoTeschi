<?php
require_once 'includes/auth.php';
$page_title = 'Mi huella verde';
$history = attended_history($user['id']);
$achs = user_achievements($user['id']);
$impact = 0; $pointsEvents = 0;
foreach ($history as $hrow) { $impact += (float)$hrow['cantidad_aportada']; $pointsEvents += (int)$hrow['puntos_otorgados']; }
$progress = next_level_info($user['puntos']);
include 'includes/header.php'; include 'includes/sidebar.php';
?>
<div class="main-content">
<?php include 'includes/topbar.php'; ?>
<section class="profile-hero reveal">
    <div class="avatar-big"><?= h(substr($user['nombre'],0,1)) ?></div>
    <div><span class="pill">Portafolio ambiental</span><h2><?= h($user['nombre']) ?></h2><p class="muted"><?= h($user['carrera']) ?> · <?= h($user['semestre']) ?>° semestre · <?= h($user['matricula']) ?></p></div>
</section>
<section class="stat-grid">
    <article class="stat-card"><span>🏆</span><h3>Puntos totales</h3><p><?= h($user['puntos']) ?></p></article>
    <article class="stat-card"><span>✅</span><h3>Campañas completadas</h3><p><?= h(count($history)) ?></p></article>
    <article class="stat-card"><span>📦</span><h3>Aportación registrada</h3><p><?= h($impact) ?></p></article>
    <article class="stat-card"><span>🌿</span><h3>Nivel actual</h3><p style="font-size:24px"><?= h($user['nivel']) ?></p></article>
</section>
<section class="two-col large-left">
    <div class="panel reveal">
        <div class="section-head"><h2>Historial de participación</h2><span class="pill">Mi Huella Verde</span></div>
        <div class="timeline big">
            <?php foreach($history as $item): ?>
            <div class="timeline-item"><b><?= h($item['titulo']) ?></b><span><?= h($item['fecha']) ?> · <?= h($item['categoria']) ?> · <?= h($item['lugar']) ?></span><small>Aportación: <?= h($item['cantidad_aportada']) ?> <?= h($item['unidad']) ?> · +<?= h($item['puntos_otorgados']) ?> EcoPuntos</small></div>
            <?php endforeach; ?>
            <?php if(!$history): ?><p class="muted">Todavía no tienes campañas completadas.</p><?php endif; ?>
        </div>
    </div>
    <div class="panel reveal delay-1">
        <h2>Progreso al siguiente nivel</h2>
        <p class="muted">Te faltan <?= h($progress['missing']) ?> puntos para <?= h($progress['next']) ?>.</p>
        <div class="progress-wrap"><div class="progress-bar" style="width: <?= h($progress['percent']) ?>%"></div></div>
        <h2 class="mt">Logros desbloqueados</h2>
        <div class="badges">
            <?php foreach($achs as $ach): ?><span class="badge"><?= h($ach['icono'] ?? '🏅') ?> <?= h($ach['nombre']) ?></span><?php endforeach; ?>
            <?php if(!$achs): ?><span class="muted-badge">Aún no hay logros.</span><?php endif; ?>
        </div>
    </div>
</section>
</div>
<?php include 'includes/footer.php'; ?>
