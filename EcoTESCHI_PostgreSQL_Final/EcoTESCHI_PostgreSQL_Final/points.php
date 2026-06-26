<?php
require_once 'includes/auth.php';
$page_title = 'EcoPuntos y logros';
$achievements = all_achievements();
$unlocked = [];
foreach (user_achievements($user['id']) as $ua) $unlocked[(int)$ua['id']] = true;
$progress = next_level_info($user['puntos']);
include 'includes/header.php'; include 'includes/sidebar.php';
?>
<div class="main-content">
<?php include 'includes/topbar.php'; ?>
<section class="panel level-card reveal">
    <div><div class="level-icon">🌿</div><h2><?= h($user['nivel']) ?></h2><p class="muted">Nivel ecológico actual</p></div>
    <div><h2><?= h($user['puntos']) ?> EcoPuntos</h2><p class="muted">Sigue participando para avanzar a <?= h($progress['next']) ?>.</p><div class="progress-wrap"><div class="progress-bar" style="width: <?= h($progress['percent']) ?>%"></div></div></div>
</section>
<section class="achievement-grid">
<?php foreach($achievements as $a): $is = !empty($unlocked[(int)$a['id']]); ?>
    <article class="achievement-card <?= $is ? 'unlocked' : '' ?> reveal">
        <span><?= h($a['icono'] ?? '🏅') ?></span><h3><?= h($a['nombre']) ?></h3><p><?= h($a['descripcion']) ?></p><small><?= $is ? 'Desbloqueado' : h($a['puntos_necesarios']) . ' puntos requeridos' ?></small>
    </article>
<?php endforeach; ?>
</section>
</div>
<?php include 'includes/footer.php'; ?>
