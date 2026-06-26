<?php
require_once 'includes/auth.php';
require_role(['admin','organizador']);
$page_title = 'Panel admin';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        create_campaign([
            'titulo'=>trim($_POST['titulo'] ?? ''),
            'descripcion'=>trim($_POST['descripcion'] ?? ''),
            'categoria'=>trim($_POST['categoria'] ?? ''),
            'lugar'=>trim($_POST['lugar'] ?? ''),
            'fecha'=>$_POST['fecha'] ?? date('Y-m-d'),
            'hora'=>$_POST['hora'] ?? '10:00',
            'cupo'=>(int)($_POST['cupo'] ?? 30),
            'puntos_recompensa'=>(int)($_POST['puntos_recompensa'] ?? 50),
            'meta'=>(float)($_POST['meta'] ?? 100),
            'unidad'=>trim($_POST['unidad'] ?? 'piezas'),
            'estado'=>$_POST['estado'] ?? 'Activa',
            'creado_por'=>$user['id']
        ]);
        set_flash('success','Campaña creada correctamente.');
    } catch(Exception $e) { set_flash('error','No se pudo crear la campaña. Revisa los datos.'); }
    redirect('admin.php');
}
$campaigns = all_campaigns();
$users = all_users();
$registrations = all_registrations();
$attendances = all_attendances();
usort($campaigns, fn($a,$b) => strcmp($b['fecha'], $a['fecha']));
$active = count(array_filter($campaigns, fn($c)=>($c['estado'] ?? '') === 'Activa'));
$totalUsers = count(array_filter($users, fn($u)=>($u['rol'] ?? '') === 'estudiante'));
$validAttendance = count(array_filter($attendances, fn($a)=>!empty($a['asistio'])));
$totalImpact = 0;
foreach($attendances as $a){ if(!empty($a['asistio'])) $totalImpact += (float)($a['cantidad_aportada'] ?? 0); }
function admin_campaign_metrics($campaign, $registrations, $attendances) {
    $cid = (int)$campaign['id'];
    $inscritos = count(array_filter($registrations, fn($r)=>(int)$r['campaign_id'] === $cid));
    $asistencias = array_values(array_filter($attendances, fn($a)=>(int)$a['campaign_id'] === $cid && !empty($a['asistio'])));
    $impacto = 0;
    foreach($asistencias as $a) $impacto += (float)($a['cantidad_aportada'] ?? 0);
    $meta = max(1, (float)($campaign['meta'] ?? 1));
    return ['inscritos'=>$inscritos, 'asistencias'=>count($asistencias), 'impacto'=>$impacto, 'avance'=>min(100, round(($impacto/$meta)*100))];
}
include 'includes/header.php'; include 'includes/sidebar.php';
?>
<div class="main-content admin-pro">
<?php include 'includes/topbar.php'; ?>

<section class="admin-hero reveal">
    <div>
        <span class="pill white">Centro de mando verde</span>
        <h2>Administra campañas con evidencia, metas y seguimiento real.</h2>
        <p>Este panel distingue a EcoTESCHI porque no solo crea eventos: permite priorizar campañas, revisar impacto, medir asistencia y preparar reportes visuales para dirección o jurado.</p>
    </div>
    <div class="admin-orb">
        <img src="assets/img/mascota.png" alt="Mascota EcoTESCHI">
        <b>Modo administrador</b>
        <span>Control total del impacto</span>
    </div>
</section>

<section class="stat-grid admin-stats reveal delay-1">
    <article class="stat-card"><span>🌿</span><h3>Campañas activas</h3><p><?= h($active) ?></p></article>
    <article class="stat-card"><span>🎓</span><h3>Alumnos registrados</h3><p><?= h($totalUsers) ?></p></article>
    <article class="stat-card"><span>✅</span><h3>Asistencias validadas</h3><p><?= h($validAttendance) ?></p></article>
    <article class="stat-card"><span>♻️</span><h3>Aportación total</h3><p><?= h($totalImpact) ?></p></article>
</section>

<section class="admin-plus-grid reveal delay-2">
    <article class="panel admin-command-card">
        <div class="section-head"><h2>Semáforo de impacto</h2><span class="pill">Prioridad</span></div>
        <div class="traffic-list">
            <div><i class="red"></i><b>Urgente</b><span>Campañas con baja asistencia o meta menor a 35%.</span></div>
            <div><i class="yellow"></i><b>Atención</b><span>Buen registro, pero falta evidencia de impacto.</span></div>
            <div><i class="green"></i><b>Fuerte</b><span>Lista para reporte, constancia o exposición.</span></div>
        </div>
    </article>
    <article class="panel admin-command-card">
        <div class="section-head"><h2>Plantillas rápidas</h2><span class="pill">Plus admin</span></div>
        <div class="template-buttons">
            <button type="button" onclick="fillCampaign('PET')">♻️ PET</button>
            <button type="button" onclick="fillCampaign('Tapitas')">💚 Tapitas</button>
            <button type="button" onclick="fillCampaign('Limpieza')">🧤 Limpieza</button>
            <button type="button" onclick="fillCampaign('Electronicos')">🖥️ Electrónicos</button>
        </div>
        <p class="muted">El administrador puede iniciar campañas con datos precargados para no perder tiempo durante la organización.</p>
    </article>
    <article class="panel admin-command-card">
        <div class="section-head"><h2>Ruta de evidencia</h2><span class="pill">Diferencial</span></div>
        <ol class="evidence-steps">
            <li>Registrar campaña</li><li>Inscribir alumnos</li><li>Validar asistencia</li><li>Capturar aportación</li><li>Generar reporte de impacto</li>
        </ol>
    </article>
</section>

<section class="two-col large-left">
    <div class="panel reveal">
        <div class="section-head"><h2>Crear campaña ambiental</h2><span class="pill">Formulario inteligente</span></div>
        <form method="POST" class="form grid-form" id="campaignForm">
            <div><label>Título</label><input name="titulo" id="titulo" required placeholder="Recolección de botellas PET"></div>
            <div><label>Categoría</label><select name="categoria" id="categoria" required><option>Reciclaje PET</option><option>Tapitas solidarias</option><option>Limpieza</option><option>Reforestación</option><option>Reciclaje electrónico</option><option>Cuidado del agua</option></select></div>
            <div class="span-2"><label>Descripción</label><textarea name="descripcion" id="descripcion" required placeholder="Describe la actividad y lo que se espera lograr"></textarea></div>
            <div><label>Lugar</label><input name="lugar" id="lugar" required placeholder="Plaza central"></div>
            <div><label>Fecha</label><input type="date" name="fecha" required></div>
            <div><label>Hora</label><input type="time" name="hora" required></div>
            <div><label>Cupo</label><input type="number" name="cupo" id="cupo" min="1" value="30" required></div>
            <div><label>Puntos</label><input type="number" name="puntos_recompensa" id="puntos" min="0" value="50" required></div>
            <div><label>Meta</label><input type="number" step="0.01" name="meta" id="meta" min="0" value="100" required></div>
            <div><label>Unidad</label><input name="unidad" id="unidad" required placeholder="botellas / kg / árboles"></div>
            <div><label>Estado</label><select name="estado"><option>Activa</option><option>Por iniciar</option><option>Finalizada</option></select></div>
            <button class="btn primary span-2" type="submit">Guardar campaña</button>
        </form>
    </div>

    <div class="panel reveal delay-1">
        <div class="section-head"><h2>Matriz de impacto</h2><span class="pill">Tiempo real demo</span></div>
        <div class="admin-list impact-matrix">
            <?php foreach($campaigns as $c): $m = admin_campaign_metrics($c, $registrations, $attendances); ?>
                <a href="campaign-detail.php?id=<?= h($c['id']) ?>">
                    <b><?= h($c['titulo']) ?></b>
                    <small><?= h($c['categoria']) ?> · <?= h($c['fecha']) ?> · <?= h($c['estado']) ?></small>
                    <div class="admin-impact-row"><span>👥 <?= h($m['inscritos']) ?></span><span>✅ <?= h($m['asistencias']) ?></span><span>📦 <?= h($m['impacto']) ?> <?= h($c['unidad']) ?></span></div>
                    <div class="progress-wrap"><div class="progress-bar" style="width: <?= h($m['avance']) ?>%"></div></div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
</div>
<script>
function fillCampaign(type){
    const presets = {
        PET:['Recolección inteligente de botellas PET','Reciclaje PET','Campaña para recolectar PET por carrera, validar asistencia y medir aportación por alumno.','Explanada principal',60,50,500,'botellas'],
        Tapitas:['Tapitas solidarias TESCHI','Tapitas solidarias','Acopio de tapitas por grupo para fortalecer participación ambiental y social.','Entrada principal',80,40,1000,'tapitas'],
        Limpieza:['Brigada de limpieza del campus','Limpieza','Jornada por zonas con evidencia, asistencia y puntos para voluntarios.','Áreas verdes y cancha',45,70,5,'zonas'],
        Electronicos:['Ruta de residuos electrónicos','Reciclaje electrónico','Recepción controlada de cables, pilas, cargadores y residuos electrónicos en nave o laboratorios.','Nave Industrial',40,80,120,'piezas']
    };
    const p = presets[type];
    document.getElementById('titulo').value=p[0]; document.getElementById('categoria').value=p[1]; document.getElementById('descripcion').value=p[2];
    document.getElementById('lugar').value=p[3]; document.getElementById('cupo').value=p[4]; document.getElementById('puntos').value=p[5];
    document.getElementById('meta').value=p[6]; document.getElementById('unidad').value=p[7];
}
</script>
<?php include 'includes/footer.php'; ?>
