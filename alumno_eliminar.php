
<?php
require_once "funciones.php";
protegerAdmin();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    exit("ID inválido.");
}

$stmt = $pdo->prepare(
    "UPDATE alumnos SET activo=0 WHERE id=?"
);
$stmt->execute([$id]);

header("Location: alumnos.php");
exit;
?>
