
<?php
require_once "funciones.php";
proteger();

$usuario = usuarioActual();

$total = $pdo->query(
    "SELECT COUNT(*) FROM alumnos WHERE activo = 1"
)->fetchColumn();

$presentes = $pdo->query(
    "SELECT COUNT(*) FROM (
        SELECT alumno_id, tipo
        FROM movimientos
        WHERE id IN (
            SELECT MAX(id) FROM movimientos GROUP BY alumno_id
        ) AND tipo = 'entrada'
    ) AS p"
)->fetchColumn();

$entradas = $pdo->query(
    "SELECT COUNT(*) FROM movimientos
     WHERE tipo='entrada' AND DATE(fecha_hora)=CURDATE()"
)->fetchColumn();

$salidas = $pdo->query(
    "SELECT COUNT(*) FROM movimientos
     WHERE tipo='salida' AND DATE(fecha_hora)=CURDATE()"
)->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KidsCheck QR</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="sidebar">
    <h2>KidsCheck <span>QR</span></h2>
    <a href="dashboard.php">Inicio</a>
    <a href="alumnos.php">Alumnos</a>
    <a href="tutores.php">Tutores</a>
    <a href="escanear.php">Entrada / Salida</a>
    <a href="historial.php">Historial</a>
    <a href="logout.php">Cerrar sesión</a>
</div>

<div class="main">
    <header>
        <h1>Panel principal</h1>
        <p>Bienvenido, <?= limpiar($usuario["nombre"]) ?></p>
    </header>

    <div class="cards">
        <div class="card">
            <h3>Total de alumnos</h3>
            <p><?= $total ?></p>
        </div>

        <div class="card">
            <h3>Alumnos presentes</h3>
            <p><?= $presentes ?></p>
        </div>

        <div class="card">
            <h3>Entradas de hoy</h3>
            <p><?= $entradas ?></p>
        </div>

        <div class="card">
            <h3>Salidas de hoy</h3>
            <p><?= $salidas ?></p>
        </div>
    </div>

    <div class="panel">
        <h2>Accesos rápidos</h2>
        <a class="boton" href="alumnos.php">Administrar alumnos</a>
        <a class="boton" href="escanear.php">Registrar movimiento</a>
        <a class="boton" href="historial.php">Ver historial</a>
    </div>
</div>


<script src="app.js"></script>

</body>
</html>
