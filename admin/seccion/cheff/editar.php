<?php
include("../../templates/header.php");
include("../../bd.php");

$txtID = "";
$nombre = "";
$especialidades = "";
$descripcion = "";
$foto = "";

if (isset($_GET['txtID'])) {
    $txtID = $_GET['txtID'];
    $sentencia = $conexion->prepare("SELECT * FROM cheff WHERE id=:id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    $registro = $sentencia->fetch(PDO::FETCH_ASSOC);

    if ($registro) {
        $nombre = $registro["nombre"];
        $especialidades = $registro["especialidades"];
        $descripcion = $registro["descripcion"];
        $foto = $registro["foto"];
    }
}

if ($_POST) {
    $txtID = $_POST["txtID"];
    $nombre = $_POST["nombre"];
    $especialidades = $_POST["especialidades"]; 
    $descripcion = $_POST["descripcion"]; 
    $foto = "";
    if (isset($_FILES["foto"]["name"]) && $_FILES["foto"]["name"] != "") {
    $nombreArchivo = $_FILES["foto"]["name"];
    $tmpFoto = $_FILES["foto"]["tmp_name"];

    move_uploaded_file($tmpFoto, "../../images/" . $nombreArchivo);
    $foto = "images/" . $nombreArchivo;
} else {
    $foto = $registro["foto"];
}


    $sentencia = $conexion->prepare("UPDATE cheff 
        SET nombre=:nombre, especialidades=:especialidades, descripcion=:descripcion, foto=:foto 
        WHERE id=:id");

    $sentencia->bindParam(":nombre", $nombre);
    $sentencia->bindParam(":especialidades", $especialidades);
    $sentencia->bindParam(":descripcion", $descripcion);
    $sentencia->bindParam(":foto", $foto);
    $sentencia->bindParam(":id", $txtID);

    $sentencia->execute();

    header("Location:index.php");
}
?>
<!doctype html>
<html lang="es">
<head>
    <title>Editar Cheff</title>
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
        <div class="card-header bg-primary text-white">Editar Cheff</div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="txtID" value="<?php echo htmlspecialchars($txtID); ?>">

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre:</label>
                    <input type="text" class="form-control" name="nombre" id="nombre"
                           value="<?php echo htmlspecialchars($nombre); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="especialidades" class="form-label">Especialidades:</label>
                    <input type="text" class="form-control" name="especialidades" id="especialidades"
                           value="<?php echo htmlspecialchars($especialidades); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción:</label>
                    <textarea class="form-control" name="descripcion" id="descripcion" rows="3" required><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Foto:</label>
                    <?php if (!empty($foto)) { ?>
                        <div class="mb-2">
                            <img src="../../uploads/<?php echo $foto; ?>" alt="foto actual" width="100">
                        </div>
                    <?php } ?>
                    <input type="file" class="form-control" name="foto" id="foto">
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
