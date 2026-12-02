
<?php
require_once "funciones.php";
proteger();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    exit("Comprobante inválido.");
}

$usuario = usuarioActual();

$sql = "SELECT m.*, a.nombre, a.apellidos, a.grupo,
         c.codigo AS codigo
         FROM movimientos m
         INNER JOIN alumnos a ON a.id=m.alumno_id
         LEFT JOIN comprobantes c ON c.movimiento_id=m.id
         WHERE m.id=? AND m.tipo='salida'";

$params = [$id];

if ($usuario["rol"] !== "admin") {
    $sql .= " AND a.tutor_id=?";
    $params[] = $usuario["id"];
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$r = $stmt->fetch();

if (!$r) {
    exit("No existe el comprobante.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Comprobante KidsCheck</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="main receipt-container">
    <div class="receipt">
        <div class="logo">KidsCheck <span>QR</span></div>

        <h1>Comprobante de salida</h1>
        <p class="receipt-status">Salida registrada</p>

        <hr>

        <h2><?= limpiar($r["nombre"]." ".$r["apellidos"]) ?></h2>

        <p><strong>Grupo:</strong> <?= limpiar($r["grupo"]) ?></p>
        <p><strong>Fecha:</strong> <?= limpiar($r["fecha_hora"]) ?></p>
        <p><strong>Entrega a:</strong> <?= limpiar($r["responsable"]) ?></p>
        <p><strong>Observaciones:</strong> <?= limpiar($r["observaciones"]) ?></p>

        <hr>

        <p><strong>Folio de seguridad</strong></p>
        <div class="folio"><?= limpiar($r["codigo"]) ?></div>

        <p>Este comprobante confirma que se registró un movimiento de salida.</p>

        <button onclick="window.print()">Imprimir comprobante</button>
        <a class="boton" href="dashboard.php">Regresar</a>
    </div>
</div>

<script src="app.js"></script>

</body>
</html>
