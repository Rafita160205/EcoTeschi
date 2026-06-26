<?php
require_once 'includes/auth.php';
$id = (int)($_GET['id'] ?? 0);
$c = campaign_by_id($id);
if (!$c) { set_flash('error','Campaña no encontrada.'); redirect('campaigns.php'); }
$page_title = 'Detalle de campaña';
$registered = user_is_registered($user['id'], $id);
$inscritos = campaign_registered_count($id);
$percent = min(100, round(($inscritos / max(1, (int)$c['cupo'])) * 100));
include 'includes/header.php'; include 'includes/sidebar.php';
?>
<div class="main-content">
<?php include 'includes/topbar.php'; ?>
<section class="detail-hero reveal">
    <div><span class="pill white"><?= h($c['categoria']) ?></span><h2><?= h($c['titulo']) ?></h2><p><?= h($c['descripcion']) ?></p><div class="hero-actions"><?php if($registered): ?><span class="btn ghost-light">Ya estás inscrito</span><?php else: ?><a class="btn light" href="register-campaign.php?id=<?= h($c['id']) ?>">Inscribirme</a><?php endif; ?><a class="btn ghost-light" href="campaigns.php">Volver</a></div></div>
    <img src="assets/img/mascota.png" alt="Mascota" class="detail-mascot">
</section>
<section class="stat-grid">
    <article class="stat-card"><span>📍</span><h3>Lugar</h3><p style="font-size:22px"><?= h($c['lugar']) ?></p></article>
    <article class="stat-card"><span>📅</span><h3>Fecha</h3><p style="font-size:22px"><?= h($c['fecha']) ?></p></article>
    <article class="stat-card"><span>🏆</span><h3>EcoPuntos</h3><p><?= h($c['puntos_recompensa']) ?></p></article>
    <article class="stat-card"><span>🎯</span><h3>Meta</h3><p style="font-size:22px"><?= h($c['meta']) ?> <?= h($c['unidad']) ?></p></article>
</section>
<section class="panel reveal"><h2>Cupo de participación</h2><p class="muted"><?= h($inscritos) ?> de <?= h($c['cupo']) ?> lugares ocupados.</p><div class="progress-wrap"><div class="progress-bar" style="width: <?= h($percent) ?>%"></div></div></section>
</div>
<?php include 'includes/footer.php'; ?>
