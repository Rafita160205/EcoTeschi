<?php
require_once 'includes/auth.php';
$page_title = 'Mis inscripciones';
$rows = get_user_registrations($user['id']);
include 'includes/header.php'; include 'includes/sidebar.php';
?>
<div class="main-content">
<?php include 'includes/topbar.php'; ?>
<section class="panel reveal">
    <div class="section-head"><h2>Campañas donde estoy inscrito</h2><a class="btn secondary" href="campaigns.php">Buscar campañas</a></div>
    <div class="table-responsive">
        <table>
            <thead><tr><th>Campaña</th><th>Fecha</th><th>Lugar</th><th>Estado</th><th>Puntos</th></tr></thead>
            <tbody>
            <?php foreach($rows as $r): ?>
                <tr>
                    <td><b><?= h($r['titulo']) ?></b><br><small><?= h($r['categoria']) ?></small></td>
                    <td><?= h($r['fecha']) ?> · <?= h($r['hora']) ?></td>
                    <td><?= h($r['lugar']) ?></td>
                    <td><?= $r['asistio'] ? '<span class="status success">Asistencia confirmada</span>' : '<span class="status pending">Pendiente</span>' ?></td>
                    <td><b><?= h($r['puntos_otorgados']) ?></b></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php if(!$rows): ?><p class="muted">Aún no te has inscrito a campañas.</p><?php endif; ?>
    </div>
</section>
</div>
<?php include 'includes/footer.php'; ?>
