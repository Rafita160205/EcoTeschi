<?php
require_once 'includes/auth.php';
$page_title = 'Impacto por campaña';
$rows = result_rows();
include 'includes/header.php'; include 'includes/sidebar.php';
?>
<div class="main-content">
<?php include 'includes/topbar.php'; ?>
<section class="panel reveal">
    <div class="section-head"><div><h2>Resultados medibles</h2><p class="muted">Consulta inscritos, asistentes, aportación e impacto por evento.</p></div><a class="btn secondary" href="campaigns.php">Ver campañas</a></div>
</section>
<section class="results-grid">
<?php foreach($rows as $r): ?>
    <article class="result-card reveal">
        <span class="tag"><?= h($r['categoria']) ?></span>
        <h3><?= h($r['titulo']) ?></h3>
        <p class="muted"><?= h($r['fecha']) ?> · <?= h($r['lugar']) ?></p>
        <div class="mini-grid">
            <div><b><?= h($r['registrados']) ?></b><span>Inscritos</span></div>
            <div><b><?= h($r['asistentes']) ?></b><span>Asistentes</span></div>
            <div><b><?= h($r['puntos_otorgados']) ?></b><span>Puntos</span></div>
        </div>
        <p class="muted"><b>Impacto:</b> <?= h($r['impacto']) ?> <?= h($r['unidad']) ?> registrados de una meta de <?= h($r['meta']) ?>.</p>
        <?php $percent = min(100, round(((float)$r['impacto'] / max(1, (float)$r['meta'])) * 100)); ?>
        <div class="progress-wrap small"><div class="progress-bar" style="width: <?= h($percent) ?>%"></div></div>
    </article>
<?php endforeach; ?>
</section>
</div>
<?php include 'includes/footer.php'; ?>
