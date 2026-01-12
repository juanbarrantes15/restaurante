<?php
include("../../templates/header.php");
include("../../bd.php");

$txtID = "";
$nombre = "";
$ingredientes = "";
$precio = "";
$foto = "";
$sabor = "";

if (isset($_GET['txtID'])) {
    $txtID = $_GET['txtID'];
    $sentencia = $conexion->prepare("SELECT * FROM menu WHERE id=:id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    $registro = $sentencia->fetch(PDO::FETCH_ASSOC);

    if ($registro) {
        $nombre       = $registro["nombre"];
        $ingredientes = $registro["ingredientes"];
        $precio       = $registro["precio"];
        $foto         = $registro["foto"];
        $sabor        = $registro["sabor"]; 
    }
}

if ($_POST) {
    $txtID        = $_POST["txtID"];
    $nombre       = $_POST["nombre"];
    $ingredientes = $_POST["ingredientes"]; 
    $precio       = $_POST["precio"]; 
    $sabor        = $_POST["sabor"]; 

    if (isset($_FILES["foto"]["name"]) && $_FILES["foto"]["name"] != "") {
        $nombreArchivo = $_FILES["foto"]["name"];
        $tmpFoto = $_FILES["foto"]["tmp_name"];
        move_uploaded_file($tmpFoto, "../../images/" . $nombreArchivo);
        $foto = "images/" . $nombreArchivo;
    } else {
        $foto = $registro["foto"];
    }

    $sentencia = $conexion->prepare("UPDATE menu 
        SET nombre=:nombre, ingredientes=:ingredientes, precio=:precio, sabor=:sabor, foto=:foto
        WHERE id=:id");

    $sentencia->bindParam(":nombre", $nombre);
    $sentencia->bindParam(":ingredientes", $ingredientes);
    $sentencia->bindParam(":precio", $precio);
    $sentencia->bindParam(":sabor", $sabor);
    $sentencia->bindParam(":foto", $foto);
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();

    header("Location:index.php");
}
?>
<!doctype html>
<html lang="es">
<head>
    <title>Editar Platillo</title>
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
        <div class="card-header bg-primary text-white">Editar Platillo</div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="txtID" value="<?php echo htmlspecialchars($txtID); ?>">

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre:</label>
                    <input type="text" class="form-control" name="nombre" id="nombre"
                           value="<?php echo htmlspecialchars($nombre); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="ingredientes" class="form-label">Ingredientes:</label>
                    <textarea class="form-control" name="ingredientes" id="ingredientes" rows="3" required><?php echo htmlspecialchars($ingredientes); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="precio" class="form-label">Precio:</label>
                    <input type="number" step="0.01" class="form-control" name="precio" id="precio"
                           value="<?php echo htmlspecialchars($precio); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="sabor" class="form-label">Sabor:</label>
                    <select class="form-control" name="sabor" id="sabor" required>
                        <option value="dulce"   <?php echo ($sabor=="dulce")?"selected":""; ?>>Dulce</option>
                        <option value="salado"  <?php echo ($sabor=="salado")?"selected":""; ?>>Salado</option>
                        <option value="picante" <?php echo ($sabor=="picante")?"selected":""; ?>>Picante</option>
                        <option value="acido"   <?php echo ($sabor=="acido")?"selected":""; ?>>Ácido</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Foto actual:</label><br>
                    <?php if($foto!=""){ ?>
                        <img src="../../<?php echo $foto; ?>" class="img-thumbnail mb-2" width="150">
                    <?php } else { ?>
                        <p>No hay foto cargada.</p>
                    <?php } ?>
                    <input type="file" class="form-control" name="foto" id="foto" accept="image/*">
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
