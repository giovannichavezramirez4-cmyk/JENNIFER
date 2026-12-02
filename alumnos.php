
<?php
require_once "funciones.php";
proteger();

$usuario = usuarioActual();

if ($usuario["rol"] === "admin") {
    $alumnos = $pdo->query(
        "SELECT a.*, u.nombre AS tutor
         FROM alumnos a
         LEFT JOIN usuarios u ON a.tutor_id=u.id
         WHERE a.activo=1 ORDER BY a.apellidos"
    )->fetchAll();
} else {
    $stmt = $pdo->prepare(
        "SELECT * FROM alumnos
         WHERE tutor_id=? AND activo=1 ORDER BY apellidos"
    );
    $stmt->execute([$usuario["id"]]);
    $alumnos = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Alumnos</title>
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
    <h1>Alumnos</h1>

    <?php if ($usuario["rol"] === "admin"): ?>
    <div class="panel">
        <h2>Agregar alumno</h2>

        <form action="alumno_guardar.php" method="POST">
            <label>Nombre</label>
            <input name="nombre" required>

            <label>Apellidos</label>
            <input name="apellidos" required>

            <label>Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento">

            <label>Grupo</label>
            <input name="grupo">

            <label>Tutor</label>
            <select name="tutor_id">
                <option value="">Sin tutor asignado</option>
                <?php
                $tutores = $pdo->query(
                    "SELECT id,nombre FROM usuarios
                     WHERE rol='tutor' AND activo=1"
                )->fetchAll();

                foreach ($tutores as $tutor):
                ?>
                <option value="<?= $tutor["id"] ?>">
                    <?= limpiar($tutor["nombre"]) ?>
                </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Guardar alumno</button>
        </form>
    </div>
    <?php endif; ?>

    <div class="panel">
        <h2>Lista de alumnos</h2>

        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Grupo</th>
                    <th>Tutor</th>
                    <th>QR</th>
                    <?php if ($usuario["rol"] === "admin"): ?>
                    <th>Acción</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($alumnos as $alumno): ?>
                <tr>
                    <td>
                        <?= limpiar($alumno["nombre"]." ".$alumno["apellidos"]) ?>
                    </td>
                    <td><?= limpiar($alumno["grupo"]) ?></td>
                    <td><?= limpiar($alumno["tutor"] ?? "") ?></td>
                    <td>
                        <a href="qr.php?id=<?= $alumno["id"] ?>">Ver QR</a>
                    </td>

                    <?php if ($usuario["rol"] === "admin"): ?>
                    <td>
                        <a href="alumno_eliminar.php?id=<?= $alumno["id"] ?>"
                           onclick="return confirm('¿Deseas desactivar este alumno?')">
                           Eliminar
                        </a>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="app.js"></script>

</body>
</html>
