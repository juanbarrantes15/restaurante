<!doctype html>
<html lang="es">
<head>
    <title>Crear Cheff</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
</head>

<body>
<?php 
include("../../bd.php"); 
include("../../templates/header.php");

if ($_POST) {
    $nombre = $_POST["nombre"];
    $especialidades = $_POST["especialidades"];
    $descripcion = $_POST["descripcion"];

    $foto = "";
    if (isset($_FILES["foto"]["name"]) && $_FILES["foto"]["name"] != "") {
    $nombreArchivo = $_FILES["foto"]["name"];
    $tmpFoto = $_FILES["foto"]["tmp_name"];

    move_uploaded_file($tmpFoto, "../../imagenes/" . $nombreArchivo);
    $foto = "imagenes/" . $nombreArchivo;
}


    $sentencia = $conexion->prepare("INSERT INTO cheff (nombre, especialidades, descripcion, foto) 
                                     VALUES (:nombre, :especialidades, :descripcion, :foto)");

    $sentencia->bindParam(":nombre", $nombre);
    $sentencia->bindParam(":especialidades", $especialidades);
    $sentencia->bindParam(":descripcion", $descripcion);
    $sentencia->bindParam(":foto", $foto);

    $sentencia->execute();
    header("Location:index.php");
    exit;
}
?>

<section class="container mt-4">
    <main>
        <div class="card">
            <div class="card-header">Agregar Cheff</div>
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" name="nombre" id="nombre"
                               placeholder="Escriba el nombre del cheff" required />
                    </div>

                    <div class="mb-3">
                        <label for="especialidades" class="form-label">Especialidades:</label>
                        <input type="text" class="form-control" name="especialidades" id="especialidades"
                               placeholder="Ejemplo: comida italiana, postres" required />
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <textarea class="form-control" name="descripcion" id="descripcion"
                                  placeholder="Escriba una descripción del cheff" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto:</label>
                        <input type="file" class="form-control" name="foto" id="foto" />
                    </div>

                    <button type="submit" class="btn btn-success">Crear Cheff</button>
                    <a class="btn btn-danger" href="index.php" role="button">Cancelar</a>
                </form>
            </div>
        </div>
    </main>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
