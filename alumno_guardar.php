
<?php
require_once "funciones.php";
protegerAdmin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: alumnos.php");
    exit;
}

$nombre = trim($_POST["nombre"] ?? "");
$apellidos = trim($_POST["apellidos"] ?? "");
$fecha = $_POST["fecha_nacimiento"] ?: null;
$grupo = trim($_POST["grupo"] ?? "");
$tutor = $_POST["tutor_id"] ?: null;

if ($nombre === "" || $apellidos === "") {
    exit("El nombre y los apellidos son obligatorios.");
}

$token = tokenQR();

$stmt = $pdo->prepare(
    "INSERT INTO alumnos
     (nombre, apellidos, fecha_nacimiento, grupo, qr_token, tutor_id)
     VALUES (?, ?, ?, ?, ?, ?)"
);

$stmt->execute([
    $nombre,
    $apellidos,
    $fecha,
    $grupo,
    $token,
    $tutor
]);

header("Location: alumnos.php");
exit;
?>
