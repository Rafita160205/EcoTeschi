<?php
require_once 'includes/auth.php';
$page_title = 'Mapa verde TESCHI';
include 'includes/header.php'; include 'includes/sidebar.php';
?>
<div class="main-content">
<?php include 'includes/topbar.php'; ?>
<section class="panel reveal">
    <div class="section-head"><div><h2>Mapa de instalaciones</h2><p class="muted">Referencia visual para ubicar campañas ambientales dentro del campus.</p></div><a class="btn secondary" href="campaigns.php">Ver campañas</a></div>
    <div class="map-box"><img src="assets/img/mapa_teschi.png" alt="Mapa de instalaciones TESCHI"></div>
    <div class="map-legend"><span>♻️ Punto de recolección PET</span><span>🧢 Tapitas solidarias</span><span>🌳 Zonas verdes</span><span>✅ Área de registro</span></div>
</section>
</div>
<?php include 'includes/footer.php'; ?>
