<?php
require_once 'includes/auth.php';
$page_title = 'Editar perfil';
$animals = ['🐝'=>'Abeja TESCHI','🐢'=>'Tortuga recicladora','🦊'=>'Zorro guardián','🐼'=>'Panda verde','🐸'=>'Rana del campus','🦉'=>'Búho estratégico','🐰'=>'Conejo voluntario','🦝'=>'Mapache recolector'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updated = $user;
    $updated['nombre'] = trim($_POST['nombre'] ?? $user['nombre']);
    $updated['carrera'] = trim($_POST['carrera'] ?? $user['carrera']);
    $updated['semestre'] = (int)($_POST['semestre'] ?? $user['semestre']);
    $updated['correo'] = trim($_POST['correo'] ?? $user['correo']);
    $updated['avatar_animal'] = $_POST['avatar_animal'] ?? ($user['avatar_animal'] ?? '🐝');
    if (save_user($updated)) set_flash('success','Perfil actualizado correctamente.'); else set_flash('error','No se pudo actualizar el perfil.');
    redirect('profile.php');
}
$avatar = $user['avatar_animal'] ?? '🐝';
include 'includes/header.php'; include 'includes/sidebar.php';
?>
<div class="main-content">
<?php include 'includes/topbar.php'; ?>
<section class="two-col large-left edit-profile-layout">
    <div class="panel reveal">
        <div class="section-head"><h2>Editar perfil</h2><a href="profile.php">Volver</a></div>
        <form method="POST" class="form grid-form">
            <div class="span-2">
                <label>Mini perfil estilo jugador</label>
                <div class="animal-picker">
                    <?php foreach($animals as $emoji=>$name): ?>
                        <label class="animal-option <?= $avatar === $emoji ? 'selected' : '' ?>">
                            <input type="radio" name="avatar_animal" value="<?= h($emoji) ?>" <?= $avatar === $emoji ? 'checked' : '' ?>>
                            <span><?= h($emoji) ?></span><small><?= h($name) ?></small>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div><label>Nombre</label><input name="nombre" value="<?= h($user['nombre']) ?>" required></div>
            <div><label>Matrícula</label><input value="<?= h($user['matricula']) ?>" disabled></div>
            <div><label>Carrera</label><input name="carrera" value="<?= h($user['carrera']) ?>" required></div>
            <div><label>Semestre</label><input type="number" name="semestre" min="1" max="12" value="<?= h($user['semestre']) ?>" required></div>
            <div class="span-2"><label>Correo</label><input type="email" name="correo" value="<?= h($user['correo']) ?>" required></div>
            <button class="btn primary span-2" type="submit">Guardar cambios</button>
        </form>
    </div>
    <aside class="panel mini-profile-preview reveal delay-1">
        <span class="pill">Vista previa</span>
        <div class="xbox-avatar big"><span id="avatarPreview"><?= h($avatar) ?></span></div>
        <h2><?= h($user['nombre']) ?></h2>
        <p class="muted"><?= h($user['carrera']) ?></p>
        <div class="preview-gamertag">EcoNivel: <b><?= h($user['nivel']) ?></b></div>
        <p class="muted">Este mini perfil hace que cada alumno tenga identidad visual propia dentro de EcoTESCHI.</p>
    </aside>
</section>
</div>
<script>
document.querySelectorAll('input[name="avatar_animal"]').forEach(input => {
    input.addEventListener('change', () => {
        document.getElementById('avatarPreview').textContent = input.value;
        document.querySelectorAll('.animal-option').forEach(x=>x.classList.remove('selected'));
        input.closest('.animal-option').classList.add('selected');
    });
});
</script>
<?php include 'includes/footer.php'; ?>
