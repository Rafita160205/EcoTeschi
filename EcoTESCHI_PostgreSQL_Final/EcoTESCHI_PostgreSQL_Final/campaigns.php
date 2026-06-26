<?php
require_once 'includes/auth.php';
$page_title = 'Campañas activas';
$category = $_GET['categoria'] ?? '';
$campaigns = all_campaigns();
if ($category !== '') $campaigns = array_values(array_filter($campaigns, fn($c) => $c['categoria'] === $category));
usort($campaigns, fn($a,$b) => strcmp($a['fecha'] . $a['hora'], $b['fecha'] . $b['hora']));
$cats = [];
foreach (all_campaigns() as $c) $cats[$c['categoria']] = true;
include 'includes/header.php'; include 'includes/sidebar.php';
?>
<div class="main-content">
<?php include 'includes/topbar.php'; ?>
<section class="panel reveal">
    <div class="section-head"><div><h2>Campañas ambientales universitarias</h2><p class="muted">Actividades reales del campus: PET, tapitas, limpieza, reforestación y cuidado del agua.</p></div><a class="btn secondary" href="mapa-campus.php">Ver mapa</a></div>
    <div class="filters">
        <a class="filter <?= $category===''?'active':'' ?>" href="campaigns.php">Todas</a>
        <?php foreach(array_keys($cats) as $cat): ?><a class="filter <?= $category===$cat?'active':'' ?>" href="campaigns.php?categoria=<?= urlencode($cat) ?>"><?= h($cat) ?></a><?php endforeach; ?>
    </div>
</section>
<section class="campaign-grid">
<?php foreach($campaigns as $c): $inscritos = campaign_registered_count($c['id']); $percent = min(100, round(($inscritos / max(1, (int)$c['cupo'])) * 100)); ?>
    <article class="campaign-card reveal">
        <div class="campaign-top"><span class="tag"><?= h($c['categoria']) ?></span><span class="points">+<?= h($c['puntos_recompensa']) ?> pts</span></div>
        <h2><?= h($c['titulo']) ?></h2>
        <p><?= h($c['descripcion']) ?></p>
        <div class="meta"><span>📍 <?= h($c['lugar']) ?></span><span>📅 <?= h($c['fecha']) ?> · <?= h($c['hora']) ?></span><span>👥 <?= h($inscritos) ?>/<?= h($c['cupo']) ?> inscritos</span><span>🎯 Meta: <?= h($c['meta']) ?> <?= h($c['unidad']) ?></span></div>
        <div class="progress-wrap small"><div class="progress-bar" style="width: <?= h($percent) ?>%"></div></div>
        <div class="card-actions"><a class="btn secondary full" href="campaign-detail.php?id=<?= h($c['id']) ?>">Ver detalle</a>
        <?php if(user_is_registered($user['id'], $c['id'])): ?><span class="btn disabled full">Ya inscrito</span><?php else: ?><a class="btn primary full" href="register-campaign.php?id=<?= h($c['id']) ?>">Inscribirme</a><?php endif; ?></div>
    </article>
<?php endforeach; ?>
</section>
</div>
<?php include 'includes/footer.php'; ?>
