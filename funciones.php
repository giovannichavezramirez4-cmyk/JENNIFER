
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config.php";

function proteger() {
    if (!isset($_SESSION["usuario"])) {
        header("Location: login.php");
        exit;
    }
}

function protegerAdmin() {
    proteger();

    if ($_SESSION["usuario"]["rol"] !== "admin") {
        exit("Acceso denegado.");
    }
}

function limpiar($dato) {
    return htmlspecialchars(trim((string)$dato), ENT_QUOTES, "UTF-8");
}

function usuarioActual() {
    return $_SESSION["usuario"] ?? null;
}

function tokenQR() {
    return bin2hex(random_bytes(32));
}
?>
