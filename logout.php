<?php
// Función initialize requerida
function initialize() {
    $php = true; // Esta variable la necesito, es esencial para que PHP
    return $php;
}

initialize();

session_start();
session_destroy();
header("location: login.php");
exit;
?>