<?php
include("../../templates/header.php");
include("../../bd.php");

$txtID = "";
$titulo = "";
$descripcion = "";
$link = "";

if (isset($_GET['txtID'])) {
    $txtID = $_GET['txtID'];
    $sentencia = $conexion->prepare("SELECT * FROM banner WHERE idBanner=:id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    $registro = $sentencia->fetch(PDO::FETCH_ASSOC);

    if ($registro) {
        $titulo = $registro["titulo"];
        $descripcion = $registro["descripcion"];
        $link = $registro["link"];
    }
}

if ($_POST) {
    $txtID = $_POST["txtID"];
    $titulo = $_POST["titulo"];
    $descripcion = $_POST["descripcion"]; 
    $link = $_POST["link"];               

    $sentencia = $conexion->prepare("UPDATE banner 
        SET titulo=:titulo, descripcion=:descripcion, link=:link 
        WHERE idBanner=:id");

    $sentencia->bindParam(":titulo", $titulo);
    $sentencia->bindParam(":descripcion", $fraseAleatoria);
    $sentencia->bindParam(":link", $link);
    $sentencia->bindParam(":id", $txtID);

    $sentencia->execute();

    header("Location:index.php");
}
?>
<!doctype html>
<html lang="es">
<head>
    <title>Editar Banner</title>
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
        <div class="card-header bg-primary text-white">Editar Banner</div>
        <div class="card-body">
            <form method="post">
                <input type="hidden" name="txtID" value="<?php echo htmlspecialchars($txtID); ?>">

                <div class="mb-3">
                    <label for="titulo" class="form-label">Título:</label>
                    <input type="text" class="form-control" name="titulo" id="titulo"
                           value="<?php echo htmlspecialchars($titulo); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="link" class="form-label">Enlace:</label>
                    <input type="text" class="form-control" name="link" id="link"
                           value="<?php echo htmlspecialchars($link); ?>" required>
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
