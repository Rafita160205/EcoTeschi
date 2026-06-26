<?php
require_once 'includes/auth.php';
$campaign_id = (int)($_GET['id'] ?? 0);
try {
    $ok = add_registration($user['id'], $campaign_id);
    set_flash('success', $ok ? 'Inscripción realizada correctamente.' : 'Ya estabas inscrito en esta campaña.');
} catch(Exception $e) {
    set_flash('error', $e->getMessage());
}
redirect('campaign-detail.php?id=' . $campaign_id);
?>
