<?php
session_start();

// Destruir todas las variables de sesión
$_SESSION = array();
session_destroy();

// Evitar cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");



// Redirigir al login
header("Location: ../index.html");
exit();
?>
