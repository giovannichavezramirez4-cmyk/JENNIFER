
<?php
require_once "funciones.php";
protegerAdmin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Escáner KidsCheck</title>
<link rel="stylesheet" href="estilos.css">
<script src="https://unpkg.com/html5-qrcode"></script>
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
    <h1>Control de entrada y salida</h1>

    <div class="panel">
        <div id="reader"></div>

        <p id="resultadoQR">Esperando código...</p>

        <form action="registrar_movimiento.php" method="POST">
            <input type="hidden" name="token" id="tokenQR">

            <label>Responsable de entrega o recogida</label>
            <input name="responsable" required>

            <label>Tipo de movimiento</label>
            <select name="tipo" required>
                <option value="entrada">Entrada</option>
                <option value="salida">Salida</option>
            </select>

            <label>Observaciones</label>
            <textarea name="observaciones"></textarea>

            <button type="submit">Registrar movimiento</button>
        </form>
    </div>
</div>

<script>
const lector = new Html5Qrcode("reader");

lector.start(
    { facingMode: "environment" },
    { fps: 10, qrbox: 250 },
    (texto) => {
        if (texto.startsWith("KIDSCHECK:")) {
            const token = texto.replace("KIDSCHECK:", "");
            document.getElementById("tokenQR").value = token;
            document.getElementById("resultadoQR").textContent =
                "Código detectado. Completa los datos.";
            lector.pause(true);
        }
    },
    () => {}
).catch(error => {
    document.getElementById("resultadoQR").textContent =
        "No se pudo iniciar la cámara.";
});
</script>

<script src="app.js"></script>

</body>
</html>
