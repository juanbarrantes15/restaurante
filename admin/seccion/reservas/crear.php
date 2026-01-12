<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}
include("../../bd.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fila = isset($_POST['fila']) ? intval($_POST['fila']) : 0;
    $columna = isset($_POST['columna']) ? intval($_POST['columna']) : 0;

    if ($fila > 0 && $columna > 0) {
        $stmt = $conexion->prepare("INSERT INTO mesas (cliente, estado, fila, columna) VALUES (NULL, 1, ?, ?)");
        $stmt->execute([$fila, $columna]);

        header("Location: index.php?mensaje=Mesa creada correctamente");
        exit;
    } else {
        $error = "Fila y Columna deben ser mayores que 0.";
    }
}
?>
<?php include("../../templates/header.php"); ?>
<!doctype html>
<html lang="es">
<head>
    <title>Agregar Mesa</title>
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
    <h2 class="mb-3">Agregar Nueva Mesa</h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="fila" class="form-label">Fila</label>
            <input type="number" class="form-control" id="fila" name="fila" required min="1">
        </div>
        <div class="mb-3">
            <label for="columna" class="form-label">Columna</label>
            <input type="number" class="form-control" id="columna" name="columna" required min="1">
        </div>
        <button type="submit" class="btn btn-success">Guardar Mesa</button>
        <a href="index.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>
</body>
</html>

