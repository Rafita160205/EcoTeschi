<?php
require_once 'includes/auth.php';
$page_title = 'Ranking verde';
$top = array_values(array_filter(all_users(), fn($u) => ($u['rol'] ?? '') === 'estudiante'));
usort($top, fn($a,$b) => ((int)$b['puntos'] <=> (int)$a['puntos']) ?: strcmp($a['nombre'], $b['nombre']));
$top = array_slice($top, 0, 10);
$careers = [];
foreach (all_users() as $u) if (($u['rol'] ?? '') === 'estudiante') { $career=$u['carrera']; if(!isset($careers[$career])) $careers[$career]=['carrera'=>$career,'estudiantes'=>0,'puntos'=>0]; $careers[$career]['estudiantes']++; $careers[$career]['puntos'] += (int)$u['puntos']; }
usort($careers, fn($a,$b) => $b['puntos'] <=> $a['puntos']);
include 'includes/header.php'; include 'includes/sidebar.php';
?>
<div class="main-content">
<?php include 'includes/topbar.php'; ?>
<section class="two-col">
    <div class="panel reveal"><div class="section-head"><h2>Top voluntarios</h2><span class="pill">Competencia sana</span></div><div class="ranking-list">
    <?php foreach($top as $i=>$u): ?><div class="ranking-item"><span class="rank">#<?= $i+1 ?></span><div><b><?= h($u['nombre']) ?></b><small><?= h($u['carrera']) ?> · <?= h($u['nivel']) ?></small></div><strong><?= h($u['puntos']) ?> pts</strong></div><?php endforeach; ?>
    </div></div>
    <div class="panel reveal delay-1"><div class="section-head"><h2>Ranking por carrera</h2></div>
    <?php foreach($careers as $c): ?><div class="career-row"><b><?= h($c['carrera']) ?></b><strong><?= h($c['puntos']) ?> pts</strong><small><?= h($c['estudiantes']) ?> estudiantes registrados</small></div><?php endforeach; ?>
    </div>
</section>
</div>
<?php include 'includes/footer.php'; ?>
