<?php
require_once 'includes/auth.php';
$page_title = 'Seguridad';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new = trim($_POST['password'] ?? '');
    if (strlen($new) < 6) {
        set_flash('error','La contraseña debe tener al menos 6 caracteres.');
    } else {
        $updated = $user;
        $updated['password'] = password_hash($new, PASSWORD_DEFAULT);
        if (save_user($updated)) set_flash('success','Contraseña actualizada correctamente.'); else set_flash('error','No se pudo actualizar la contraseña.');
    }
    redirect('security.php');
}
include 'includes/header.php'; include 'includes/sidebar.php';
?>
<div class="main-content">
<?php include 'includes/topbar.php'; ?>
<section class="two-col">
    <div class="panel reveal">
        <div class="section-head"><h2>Seguridad de la cuenta</h2><a href="profile.php">Volver</a></div>
        <form method="POST" class="form">
            <label>Nueva contraseña</label>
            <input type="password" name="password" required placeholder="Mínimo 6 caracteres">
            <button class="btn primary" type="submit">Actualizar contraseña</button>
        </form>
    </div>
    <div class="panel reveal delay-1 security-tips">
        <h2>Recomendaciones</h2>
        <p>✅ Usa una contraseña diferente a otras plataformas.</p>
        <p>✅ No compartas tu acceso con otros usuarios.</p>
        <p>✅ Cierra sesión si usas una computadora compartida.</p>
        <p>✅ Revisa tus puntos y campañas registradas con frecuencia.</p>
    </div>
</section>
</div>
<?php include 'includes/footer.php'; ?>
