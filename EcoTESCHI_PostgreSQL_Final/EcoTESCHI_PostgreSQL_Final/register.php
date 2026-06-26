<?php
require_once 'includes/init.php';
if (is_logged_in()) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $matricula = trim($_POST['matricula'] ?? '');
    $carrera = trim($_POST['carrera'] ?? '');
    $semestre = (int)($_POST['semestre'] ?? 1);
    $correo = trim($_POST['correo'] ?? '');
    $passwordInput = $_POST['password'] ?? '';
    if ($nombre === '' || $matricula === '' || $carrera === '' || $correo === '' || strlen($passwordInput) < 6) {
        $error = 'Completa todos los campos. La contraseña debe tener mínimo 6 caracteres.';
    } else {
        try {
            $new = create_user([
                'nombre'=>$nombre,
                'matricula'=>$matricula,
                'carrera'=>$carrera,
                'semestre'=>$semestre,
                'correo'=>$correo,
                'password'=>password_hash($passwordInput, PASSWORD_DEFAULT)
            ]);
            $_SESSION['user_id'] = $new['id'];
            $_SESSION['rol'] = $new['rol'];
            $_SESSION['show_welcome'] = true;
            redirect('welcome.php');
        } catch (Exception $e) {
            $error = 'No se pudo registrar. Revisa que la matrícula o correo no estén repetidos.';
        }
    }
}
$page_title = 'Registro';
include 'includes/header.php';
?>
<main class="auth-page register-layout">
    <section class="auth-card wide reveal">
        <h2>Crear cuenta de voluntario</h2>
        <p>Regístrate para participar en campañas ambientales universitarias.</p>
        <?php if ($error): ?><div class="flash flash-error"><?= h($error) ?></div><?php endif; ?>
        <form method="POST" class="form grid-form">
            <div><label>Nombre completo</label><input type="text" name="nombre" required placeholder="Nombre del estudiante"></div>
            <div><label>Matrícula</label><input type="text" name="matricula" required placeholder="20260001"></div>
            <div><label>Carrera</label><select name="carrera" required><option value="">Selecciona una carrera</option><option>Ingeniería en Sistemas Computacionales</option><option>Ingeniería Industrial</option><option>Ingeniería Mecatrónica</option><option>Ingeniería Química</option><option>Administración</option><option>Gastronomía</option><option>Animación Digital</option></select></div>
            <div><label>Semestre</label><input type="number" name="semestre" min="1" max="12" value="1" required></div>
            <div><label>Correo institucional</label><input type="email" name="correo" required placeholder="correo@teschi.edu.mx"></div>
            <div><label>Contraseña</label><input type="password" name="password" required minlength="6" placeholder="Mínimo 6 caracteres"></div>
            <button class="btn primary full span-2" type="submit">Registrarme y entrar</button>
        </form>
        <p class="auth-note">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
