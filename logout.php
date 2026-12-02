
<?php
require_once "funciones.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare(
        "SELECT * FROM usuarios
         WHERE correo = ? AND activo = 1 LIMIT 1"
    );

    $stmt->execute([$correo]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario["password"])) {
        session_regenerate_id(true);

        $_SESSION["usuario"] = [
            "id" => $usuario["id"],
            "nombre" => $usuario["nombre"],
            "correo" => $usuario["correo"],
            "rol" => $usuario["rol"]
        ];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Correo o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KidsCheck QR | Acceso</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body class="login-body">

<div class="login-card">
    <div class="logo">KidsCheck <span>QR</span></div>
    <h1>Bienvenido</h1>
    <p>Control seguro de entrada y salida</p>

    <?php if ($error): ?>
        <div class="error"><?= limpiar($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Correo electrónico</label>
        <input type="email" name="correo" required>

        <label>Contraseña</label>
        <input type="password" name="password" required>

        <button type="submit">Iniciar sesión</button>
    </form>
</div>

<script src="app.js"></script>

</body>
</html>
