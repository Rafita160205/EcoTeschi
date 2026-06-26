<?php
/*
    CONFIGURACIÓN POSTGRESQL - EcoTESCHI

    1) Crea una base llamada ecoteschi en pgAdmin o deja que el sistema la intente crear.
    2) Si tu usuario postgres tiene contraseña, escríbela en $password.
    3) En XAMPP activa en php.ini:
       extension=pdo_pgsql
       extension=pgsql
*/

$host = "localhost";
$port = "5432";
$dbname = "ecoteschi";
$username = "postgres";
$password = ""; // Cambia esto si tu PostgreSQL tiene contraseña.

function ecoteschi_connection_error($message) {
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Error PostgreSQL</title>';
    echo '<style>body{font-family:Segoe UI,Arial,sans-serif;background:#f7fbf7;color:#0D1F17;padding:35px}.box{max-width:920px;margin:auto;background:#fff;border:1px solid #dcebdd;border-radius:24px;padding:28px;box-shadow:0 16px 38px rgba(15,122,61,.12)}h1{color:#0F7A3D}code{background:#EAF7EC;padding:3px 7px;border-radius:8px}.err{background:#fee2e2;color:#991b1b;padding:14px;border-radius:16px}</style></head><body><div class="box">';
    echo '<h1>Error de conexión a PostgreSQL</h1>';
    echo '<p>Revisa <b>config/db.php</b>, usuario, contraseña, puerto y que estén habilitadas las extensiones <b>pdo_pgsql</b> y <b>pgsql</b> en PHP.</p>';
    echo '<p>También puedes crear manualmente la base: <code>CREATE DATABASE ecoteschi;</code> y luego importar <code>sql/ecoteschi_postgres.sql</code>.</p>';
    echo '<div class="err"><b>Detalle:</b> ' . htmlspecialchars($message, ENT_QUOTES, "UTF-8") . '</div>';
    echo '</div></body></html>';
    exit;
}

try {
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Si la base no existe, se intenta crear automáticamente conectando a la BD postgres.
    if (stripos($e->getMessage(), 'does not exist') !== false || stripos($e->getMessage(), 'no existe') !== false) {
        try {
            $maintenance = new PDO("pgsql:host=$host;port=$port;dbname=postgres", $username, $password);
            $maintenance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $maintenance->exec('CREATE DATABASE "' . str_replace('"', '""', $dbname) . '"');
            $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $inner) {
            ecoteschi_connection_error($inner->getMessage());
        }
    } else {
        ecoteschi_connection_error($e->getMessage());
    }
}
?>
