
<?php
require_once "funciones.php";
protegerAdmin();

$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$password = $_POST["password"] ?? "";

if ($nombre === "" || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    exit("Datos inválidos.");
}

if (strlen($password) < 8) {
    exit("La contraseña debe tener al menos 8 caracteres.");
}

$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare(
        "INSERT INTO usuarios(nombre,correo,password,rol)
         VALUES(?,?,?,'tutor')"
    );

    $stmt->execute([$nombre, $correo, $hash]);

    header("Location: tutores.php");
    exit;
} catch (PDOException $e) {
    exit("No fue posible crear la cuenta.");
}
?>
