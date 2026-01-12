<?php
include("../../templates/header.php");
include("../../bd.php");

$txtID = "";
$nombre = "";
$opinion = "";

if (isset($_GET['txtID'])) {
    $txtID = $_GET['txtID'];
    $sentencia = $conexion->prepare("SELECT * FROM reseña WHERE id=:id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    $registro = $sentencia->fetch(PDO::FETCH_ASSOC);

    if ($registro) {
        $nombre  = $registro["nombre"];
        $opinion = $registro["opinion"];
    }
}

if ($_POST) {
    $txtID   = $_POST["txtID"];
    $nombre  = $_POST["nombre"];
    $opinion = $_POST["opinion"];

    $sentencia = $conexion->prepare("UPDATE reseña 
        SET nombre=:nombre, opinion=:opinion
        WHERE id=:id");

    $sentencia->bindParam(":nombre", $nombre);
    $sentencia->bindParam(":opinion", $opinion);
    $sentencia->bindParam(":id", $txtID);

    $sentencia->execute();

    header("Location:index.php");
}
?>
<!doctype html>
<html lang="es">
<head>
    <title>Editar Reseña</title>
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
        <div class="card-header bg-primary text-white">Editar Reseña</div>
        <div class="card-body">
            <form method="post">
                <input type="hidden" name="txtID" value="<?php echo htmlspecialchars($txtID); ?>">

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre:</label>
                    <input type="text" class="form-control" name="nombre" id="nombre"
                           value="<?php echo htmlspecialchars($nombre); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="opinion" class="form-label">Opinión:</label>
                    <textarea class="form-control" name="opinion" id="opinion" rows="3" required><?php echo htmlspecialchars($opinion); ?></textarea>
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
