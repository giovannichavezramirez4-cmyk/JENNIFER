
<?php
require_once "funciones.php";
proteger();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    exit("Alumno inválido.");
}

$usuario = usuarioActual();

if ($usuario["rol"] === "admin") {
    $stmt = $pdo->prepare(
        "SELECT * FROM alumnos WHERE id=? AND activo=1"
    );
    $stmt->execute([$id]);
} else {
    $stmt = $pdo->prepare(
        "SELECT * FROM alumnos
         WHERE id=? AND tutor_id=? AND activo=1"
    );
    $stmt->execute([$id, $usuario["id"]]);
}

$alumno = $stmt->fetch();

if (!$alumno) {
    exit("No se encontró el alumno.");
}

$qrContenido = "KIDSCHECK:" . $alumno["qr_token"];
$qrImagen = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data="
          . urlencode($qrContenido);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>QR del alumno</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="main">
    <div class="panel qr-card">
        <h1>Código de alumno</h1>

        <h2>
            <?= limpiar($alumno["nombre"]." ".$alumno["apellidos"]) ?>
        </h2>

        <img src="<?= limpiar($qrImagen) ?>" alt="QR del alumno">

        <p>KidsCheck QR</p>

        <button onclick="window.print()">Imprimir QR</button>
        <a class="boton" href="alumnos.php">Regresar</a>
    </div>
</div>

<script src="app.js"></script>

</body>
</html>
