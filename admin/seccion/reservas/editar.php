<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}
include("../../bd.php");

if (!isset($_GET['id'])) {
    header("Location: index.php?error=No se especificó la mesa");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conexion->prepare("SELECT * FROM mesas WHERE id = ?");
$stmt->execute([$id]);
$mesa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mesa) {
    header("Location: index.php?error=Mesa no encontrada");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente = !empty($_POST['cliente']) ? $_POST['cliente'] : NULL;
    $estado = isset($_POST['estado']) ? intval($_POST['estado']) : 1;
    $fila = isset($_POST['fila']) ? intval($_POST['fila']) : $mesa['fila'];
    $columna = isset($_POST['columna']) ? intval($_POST['columna']) : $mesa['columna'];

    $stmt = $conexion->prepare("UPDATE mesas SET cliente = ?, estado = ?, fila = ?, columna = ? WHERE id = ?");
    $stmt->execute([$cliente, $estado, $fila, $columna, $id]);

    header("Location: index.php?mensaje=Mesa actualizada correctamente");
    exit;
}
?>
<?php include("../../templates/header.php"); ?>
<!doctype html>
<html lang="es">
<head>
    <title>Editar Mesa</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        crossorigin="anonymous"
    />
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-3">Editar Mesa</h2>

    <form method="POST">
        <div class="mb-3">
            <label for="fila" class="form-label">Fila</label>
            <input type="number" class="form-control" id="fila" name="fila" value="<?php echo $mesa['fila']; ?>" required min="1">
        </div>
        <div class="mb-3">
            <label for="columna" class="form-label">Columna</label>
            <input type="number" class="form-control" id="columna" name="columna" value="<?php echo $mesa['columna']; ?>" required min="1">
        </div>
        <div class="mb-3">
            <label for="estado" class="form-label">Estado</label>
            <select class="form-control" id="estado" name="estado">
                <option value="1" <?php echo $mesa['estado'] == 1 ? "selected" : ""; ?>>Libre</option>
                <option value="0" <?php echo $mesa['estado'] == 0 ? "selected" : ""; ?>>Ocupada</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="cliente" class="form-label">Cliente </label>
            <input type="text" class="form-control" id="cliente" name="cliente" value="<?php echo htmlspecialchars($mesa['cliente']); ?>">
        </div>
        <button type="submit" class="btn btn-success">Guardar Cambios</button>
        <a href="index.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>
</body>
</html>

