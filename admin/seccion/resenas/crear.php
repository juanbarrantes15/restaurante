<!doctype html>
<html lang="es">
<head>
    <title>Crear Reseña</title>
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
    $nombre  = $_POST['nombre'];
    $opinion = $_POST['opinion'];

    $sentencia = $conexion->prepare("INSERT INTO reseña (nombre, opinion) 
                                 VALUES (:nombre, :opinion)");

    $sentencia->bindParam(":nombre", $nombre);
    $sentencia->bindParam(":opinion", $opinion);

    $sentencia->execute();

    header("Location:index.php");
    
}
?>

<section class="container mt-4">
    <main>
        <div class="card">
            <div class="card-header bg-primary text-white">Agregar Reseña</div>
            <div class="card-body">
                <form action="" method="post">

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" name="nombre" id="nombre"
                               placeholder="Escriba el nombre del cliente" required />
                    </div>

                    <div class="mb-3">
                        <label for="opinion" class="form-label">Opinión:</label>
                        <textarea class="form-control" name="opinion" id="opinion"
                                  placeholder="Escriba la opinión del cliente" rows="4" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-success">Crear Reseña</button>
                    <a class="btn btn-danger" href="index.php" role="button">Cancelar</a>
                </form>
            </div>
        </div>
    </main>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
