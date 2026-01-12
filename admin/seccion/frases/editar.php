<?php
include("../../templates/header.php");
include("../../bd.php");

$txtID = "";
$texto = "";

// Obtener datos para edición
if (isset($_GET['txtID'])) {
    $txtID = $_GET['txtID'];
    $sentencia = $conexion->prepare("SELECT * FROM frases WHERE idFrase=:id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    $registro = $sentencia->fetch(PDO::FETCH_ASSOC);

    if ($registro) {
        $texto = $registro["texto"];
    }
}

// Actualizar datos
if ($_POST) {
    $txtID = $_POST["txtID"];
    $texto = $_POST["texto"];

    $sentencia = $conexion->prepare("UPDATE frases 
        SET texto=:texto 
        WHERE idFrase=:id");

    $sentencia->bindParam(":texto", $texto);
    $sentencia->bindParam(":id", $txtID);

    $sentencia->execute();

    header("Location:index.php");
}
?>
<!doctype html>
<html lang="es">
<head>
    <title>Editar Frase</title>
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
        <div class="card-header bg-primary text-white">Editar Frase</div>
        <div class="card-body">
            <form method="post">
                <input type="hidden" name="txtID" value="<?php echo htmlspecialchars($txtID); ?>">

                <div class="mb-3">
                    <label for="texto" class="form-label">Texto de la frase:</label>
                    <textarea class="form-control" name="texto" id="texto" rows="4" required><?php echo htmlspecialchars($texto); ?></textarea>
                </div>

                <button type="submit" class="btn btn-success">Guardar cambios</button>
                <a href="index.php" class="btn btn-danger">Cancelar</a>
            </form>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
