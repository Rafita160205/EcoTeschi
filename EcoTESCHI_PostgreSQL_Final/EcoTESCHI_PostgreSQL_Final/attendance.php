<?php
require_once 'includes/auth.php';
require_role(['admin','organizador']);
$page_title = 'Control de asistencia';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid = (int)($_POST['user_id'] ?? 0);
    $cid = (int)($_POST['campaign_id'] ?? 0);
    $asistio = isset($_POST['asistio']);
    $cantidad = (float)($_POST['cantidad_aportada'] ?? 0);
    try {
        mark_attendance($uid, $cid, $asistio, $cantidad, $user['id']);
        set_flash('success', 'Asistencia actualizada y puntos recalculados.');
    } catch(Exception $e) {
        set_flash('error', 'No se pudo actualizar la asistencia.');
    }
    redirect('attendance.php?campaign_id=' . $cid);
}
$campaign_id = (int)($_GET['campaign_id'] ?? 0);
$campaigns = all_campaigns();
usort($campaigns, fn($a,$b) => strcmp($b['fecha'], $a['fecha']));
$selected = $campaign_id ? campaign_by_id($campaign_id) : null;
$participants = $selected ? get_campaign_participants($campaign_id) : [];
include 'includes/header.php'; include 'includes/sidebar.php';
?>
<div class="main-content">
<?php include 'includes/topbar.php'; ?>
<section class="panel reveal">
    <h2>Seleccionar campaña</h2>
    <div class="filters">
        <?php foreach($campaigns as $c): ?><a class="filter <?= $campaign_id===(int)$c['id']?'active':'' ?>" href="attendance.php?campaign_id=<?= h($c['id']) ?>"><?= h($c['titulo']) ?></a><?php endforeach; ?>
    </div>
</section>
<?php if($selected): ?>
<section class="panel reveal delay-1">
    <div class="section-head"><h2>Lista de asistencia: <?= h($selected['titulo']) ?></h2><span class="pill">+<?= h($selected['puntos_recompensa']) ?> pts</span></div>
    <div class="table-responsive">
        <table>
            <thead><tr><th>Participante</th><th>Carrera</th><th>Aportación</th><th>Asistencia</th><th>Acción</th></tr></thead>
            <tbody>
            <?php foreach($participants as $p): ?>
            <tr>
                <td><b><?= h($p['nombre']) ?></b><br><small><?= h($p['matricula']) ?></small></td>
                <td><?= h($p['carrera']) ?></td>
                <td>
                    <form method="POST" class="attendance-form">
                    <input type="hidden" name="user_id" value="<?= h($p['user_id']) ?>">
                    <input type="hidden" name="campaign_id" value="<?= h($campaign_id) ?>">
                    <input type="number" step="0.01" min="0" name="cantidad_aportada" value="<?= h($p['cantidad_aportada']) ?>" class="small-input">
                </td>
                <td><label class="switch"><input type="checkbox" name="asistio" <?= $p['asistio']?'checked':'' ?>><span></span></label></td>
                <td><button class="btn small primary" type="submit">Guardar</button></form></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php if(!$participants): ?><p class="muted">Aún no hay inscritos en esta campaña.</p><?php endif; ?>
    </div>
</section>
<?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
