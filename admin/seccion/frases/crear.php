<?php
include("../../templates/header.php");
include("../../bd.php");

$texto = "";

if ($_POST) {
    $texto = $_POST["texto"];

    $sentencia = $conexion->prepare("INSERT INTO frases (texto) VALUES (:texto)");
    $sentencia->bindParam(":texto", $texto);
    $sentencia->execute();

    header("Location:index.php");
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
    <title>Crear Frase</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
</head>
<body>
<main class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">Crear Frase</div>
        <div class="card-body">
            <form method="post">

                <div class="mb-3">
                    <label for="texto" class="form-label">Texto de la frase:</label>
                    <textarea class="form-control" name="texto" id="texto" rows="4" required></textarea>
                </div>

                <button type="submit" class="btn btn-success">Crear Frase</button>
                <a href="index.php" class="btn btn-danger">Cancelar</a>
            </form>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
