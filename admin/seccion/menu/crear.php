<!doctype html>
<html lang="es">
<head>
    <title>Crear Platillo</title>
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

if($_POST){

    $nombre       = $_POST['nombre'];
    $ingredientes = $_POST['ingredientes'];
    $precio       = $_POST['precio'];
    $sabor        = $_POST['sabor'];  

    $foto = "";
    if (isset($_FILES["foto"]["name"]) && $_FILES["foto"]["name"] != "") {
        $nombreArchivo = $_FILES["foto"]["name"];
        $tmpFoto = $_FILES["foto"]["tmp_name"];

        move_uploaded_file($tmpFoto, "../../images/" . $nombreArchivo);
        $foto = "images/" . $nombreArchivo;
    }

    $sentencia = $conexion->prepare("INSERT INTO menu 
        (nombre, ingredientes, precio, sabor, foto) 
        VALUES (:nombre, :ingredientes, :precio, :sabor, :foto)");

    $sentencia->bindParam(":nombre", $nombre);
    $sentencia->bindParam(":ingredientes", $ingredientes);
    $sentencia->bindParam(":precio", $precio);
    $sentencia->bindParam(":sabor", $sabor);
    $sentencia->bindParam(":foto", $foto);

    $sentencia->execute();

    header("Location:index.php");
    exit;
}
?>

<section class="container mt-4">
    <main>
        <div class="card">
            <div class="card-header">Agregar Platillo al Menú</div>
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Platillo:</label>
                        <input type="text" class="form-control" name="nombre" id="nombre"
                               placeholder="Escriba el nombre" required />
                    </div>

                    <div class="mb-3">
                        <label for="ingredientes" class="form-label">Ingredientes:</label>
                        <textarea class="form-control" name="ingredientes" id="ingredientes"
                                  placeholder="Escriba los ingredientes" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="number" step="0.01" class="form-control" name="precio" id="precio"
                               placeholder="Escriba el precio" required />
                    </div>

                    <div class="mb-3">
                        <label for="sabor" class="form-label">Sabor:</label>
                        <select class="form-control" id="sabor" name="sabor" required>
                            <option value="">Seleccione un sabor</option>
                            <option value="Dulce">Dulce</option>
                            <option value="Salado">Salado</option>
                            <option value="Ácido">Ácido</option>
                            <option value="Picante">Picante</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto:</label>
                        <input type="file" class="form-control" name="foto" id="foto" accept="image/*" />
                    </div>

                    <button type="submit" class="btn btn-success">Crear Platillo</button>
                    <a class="btn btn-danger" href="index.php" role="button">Cancelar</a>
                </form>
            </div>
        </div>
    </main>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
