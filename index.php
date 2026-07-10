<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
session_start();

if (isset($_SESSION['id_usuario'])) {
    header("Location: views/dashboard.php?modulo=inicio");
    exit();
} else {
    header("Location: views/login.php");
    exit();
}
?>