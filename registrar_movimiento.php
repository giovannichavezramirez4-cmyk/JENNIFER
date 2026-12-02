
<?php
require_once "funciones.php";
protegerAdmin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: escanear.php");
    exit;
}

$token = trim($_POST["token"] ?? "");
$tipo = $_POST["tipo"] ?? "";
$responsable = trim($_POST["responsable"] ?? "");
$observaciones = trim($_POST["observaciones"] ?? "");

if ($token === "" || $responsable === "") {
    exit("Faltan datos.");
}

if (!in_array($tipo, ["entrada", "salida"], true)) {
    exit("Movimiento inválido.");
}

$stmt = $pdo->prepare(
    "SELECT * FROM alumnos WHERE qr_token=? AND activo=1"
);
$stmt->execute([$token]);
$alumno = $stmt->fetch();

if (!$alumno) {
    exit("Código no válido.");
}

$ultimo = $pdo->prepare(
    "SELECT tipo FROM movimientos
     WHERE alumno_id=? ORDER BY id DESC LIMIT 1"
);
$ultimo->execute([$alumno["id"]]);
$movimiento = $ultimo->fetch();

if ($tipo === "entrada" && $movimiento && $movimiento["tipo"] === "entrada") {
    exit("El alumno ya tiene una entrada registrada.");
}

if ($tipo === "salida" && (!$movimiento || $movimiento["tipo"] !== "entrada")) {
    exit("El alumno no tiene una entrada pendiente.");
}

$codigo = bin2hex(random_bytes(16));

$insertar = $pdo->prepare(
    "INSERT INTO movimientos
     (alumno_id,tipo,responsable,autorizado_por,
      codigo_comprobante,observaciones)
     VALUES(?,?,?,?,?,?)"
);

$insertar->execute([
    $alumno["id"],
    $tipo,
    $responsable,
    $_SESSION["usuario"]["id"],
    $codigo,
    $observaciones
]);

$movimientoID = $pdo->lastInsertId();

if ($tipo === "salida") {
    $comp = $pdo->prepare(
        "INSERT INTO comprobantes(movimiento_id,codigo)
         VALUES(?,?)"
    );
    $comp->execute([$movimientoID, $codigo]);

    header("Location: comprobante.php?id=" . $movimientoID);
    exit;
}

header("Location: dashboard.php");
exit;
?>
