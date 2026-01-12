<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}
?>
<?php
$url_base = "http://localhost/presentacion/src/Restaurante/admin";
?>

<!doctype html>
<html lang="en">
    <head>
        <title>Cheffs</title>
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>
    <body>
<?php 
include("../../bd.php"); 

if (isset($_GET['txtID'])) {
    $txtID = (isset($_GET['txtID'])) ? $_GET['txtID'] : "";

    $sentencia = $conexion->prepare("DELETE FROM cheff WHERE id = :id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();

    header("Location:index.php");
    exit;
}

$sentencia = $conexion->prepare("SELECT * FROM cheff");
$sentencia->execute();
$resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);
?>

        <?php include("../../templates/header.php"); ?>
        <section class="container mt-4">
        <main>
        <div class="card-header">
            <a class="btn btn-primary" href="crear.php" role="button">Agregar Cheff</a>
            <div class="table-sm">
                <table class="table table-light">
                    <thead class='table-dark'>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Especialidades</th>
                            <th scope="col">Descripción</th>
                            <th scope="col">Foto</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
   <?php foreach ($resultado as $cheff) { ?>
    <tr>
        <td><?php echo $cheff["id"]; ?></td>
        <td><?php echo $cheff["nombre"]; ?></td>
        <td><?php echo $cheff["especialidades"]; ?></td>
        <td><?php echo $cheff["descripcion"]; ?></td>
        <td><?php echo $cheff["foto"]; ?></td>
            
        <td>
            <a class="btn btn-info btn-sm" href="editar.php?txtID=<?= $cheff['id']; ?>" role="button">Editar</a>
            <a class="btn btn-danger btn-sm" href="index.php?txtID=<?= $cheff['id']; ?>" role="button" onclick="return confirm('¿Seguro que deseas eliminar este cheff?');">Borrar</a>
        </td>
    </tr>
   <?php } ?>
</tbody>

                </table>
            </div>
        </div>
        </main>
        </section>

        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
