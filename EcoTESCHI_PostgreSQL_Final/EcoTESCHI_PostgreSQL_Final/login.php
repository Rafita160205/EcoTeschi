<?php
require_once 'includes/init.php';
if (is_logged_in()) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $passwordInput = $_POST['password'] ?? '';
    $found = find_user_by_login($usuario);
    if ($found && verify_demo_password($passwordInput, $found['password'])) {
        $_SESSION['user_id'] = $found['id'];
        $_SESSION['rol'] = $found['rol'];
        $_SESSION['show_welcome'] = true;
        redirect('welcome.php');
    } else {
        $error = 'Usuario o contraseña incorrectos.';
    }
}
$page_title = 'Iniciar sesión';
include 'includes/header.php';
?>
<main class="auth-page">
    <section class="auth-visual reveal">
        <img src="assets/img/logo-teschi.png" alt="Logo TESCHI" class="auth-logo">
        <img src="assets/img/mascota.png" alt="Mascota EcoTESCHI" class="auth-mascot">
        <h1>EcoTESCHI</h1>
        <p>Participa, impacta y deja tu huella verde.</p>
        <div class="mini-stats"><span>♻️ Campañas</span><span>✅ Asistencia</span><span>🏆 Logros</span></div>
    </section>
    <section class="auth-card reveal delay-1">
        <h2>Bienvenido</h2>
        <p>Ingresa con correo o matrícula. Conectado a PostgreSQL.</p>
        <?php if ($error): ?><div class="flash flash-error"><?= h($error) ?></div><?php endif; ?>
        <?php show_flash(); ?>
        <form method="POST" class="form">
            <label>Correo o matrícula</label>
            <input type="text" name="usuario" required placeholder="alumno@teschi.edu.mx o 20260001">
            <label>Contraseña</label>
            <input type="password" name="password" required placeholder="Tu contraseña">
            <button class="btn primary full" type="submit">Entrar al sistema</button>
        </form>
        <p class="auth-note">¿No tienes cuenta? <a href="register.php">Regístrate aquí</a></p>
        <div class="demo-box">
            <b>Datos demo:</b><br>
            Admin: admin@teschi.edu.mx / admin123<br>
            Alumno: alumno@teschi.edu.mx / alumno123
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
