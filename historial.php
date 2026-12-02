
<?php
require_once "funciones.php";
protegerAdmin();

$stmt = $pdo->query(
    "SELECT m.*, a.nombre, a.apellidos
     FROM movimientos m
     INNER JOIN alumnos a ON a.id=m.alumno_id
     ORDER BY m.fecha_hora DESC
     LIMIT 500"
);

$registros = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Historial</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="sidebar">
    <h2>KidsCheck QR</h2>
    <a href="dashboard.php">Inicio</a>
    <a href="alumnos.php">Alumnos</a>
    <a href="tutores.php">Tutores</a>
    <a href="escanear.php">Entrada / Salida</a>
    <a href="historial.php">Historial</a>
    <a href="logout.php">Salir</a>
</div>

<div class="main">
    <h1>Historial de movimientos</h1>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Alumno</th>
                    <th>Movimiento</th>
                    <th>Fecha y hora</th>
                    <th>Responsable</th>
                    <th>Observaciones</th>
                    <th>Comprobante</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($registros as $r): ?>
                <tr>
                    <td><?= limpiar($r["nombre"]." ".$r["apellidos"]) ?></td>
                    <td><?= limpiar(ucfirst($r["tipo"])) ?></td>
                    <td><?= limpiar($r["fecha_hora"]) ?></td>
                    <td><?= limpiar($r["responsable"]) ?></td>
                    <td><?= limpiar($r["observaciones"]) ?></td>
                    <td>
                    <?php if ($r["tipo"] === "salida"): ?>
                        <a href="comprobante.php?id=<?= $r["id"] ?>">Ver</a>
                    <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="app.js"></script>

</body>
</html>
