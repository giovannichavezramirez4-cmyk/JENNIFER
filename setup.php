
<?php
require_once "config.php";

$correo = "admin@kidscheck.test";

$consulta = $pdo->prepare(
    "SELECT id FROM usuarios WHERE correo = ?"
);
$consulta->execute([$correo]);

if ($consulta->fetch()) {
    exit("El administrador ya existe.");
}

$nombre = "Administrador";
$password = password_hash("Admin123!", PASSWORD_DEFAULT);

$insertar = $pdo->prepare(
    "INSERT INTO usuarios (nombre, correo, password, rol)
     VALUES (?, ?, ?, 'admin')"
);

$insertar->execute([$nombre, $correo, $password]);

echo "Administrador creado correctamente.<br>";
echo "Correo: admin@kidscheck.test<br>";
echo "Contraseña: Admin123!<br>";
echo "Elimina setup.php después de usarlo.";
?>
