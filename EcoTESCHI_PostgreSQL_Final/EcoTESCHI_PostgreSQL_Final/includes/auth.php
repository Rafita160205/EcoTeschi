<?php
require_once __DIR__ . '/init.php';
require_login();
$user = current_user();
if (!$user) {
    session_destroy();
    redirect('login.php');
}
?>
