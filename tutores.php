
<?php
require_once "funciones.php";
protegerAdmin();

$tutores = $pdo->query(
    "SELECT id,nombre,correo,activo FROM usuarios
     WHERE rol='tutor' ORDER BY nombre"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Tutores</title>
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
    <h1>Administración de tutores</h1>

    <div class="panel">
        <h2>Crear tutor</h2>

        <form action="tutor_guardar.php" method="POST">
            <label>Nombre completo</label>
            <input name="nombre" required>

            <label>Correo</label>
            <input type="email" name="correo" required>

            <label>Contraseña inicial</label>
            <input type="password" name="password" minlength="8" required>

            <button type="submit">Crear cuenta</button>
        </form>
    </div>

    <div class="panel">
        <h2>Tutores registrados</h2>

        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($tutores as $t): ?>
                <tr>
                    <td><?= limpiar($t["nombre"]) ?></td>
                    <td><?= limpiar($t["correo"]) ?></td>
                    <td><?= $t["activo"] ? "Activo" : "Inactivo" ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="app.js"></script>

</body>
</html>
