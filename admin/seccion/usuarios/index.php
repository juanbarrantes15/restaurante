<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}
?><!doctype html>
<html lang="es">
<head>
    <title>Usuarios</title>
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

if (isset($_GET['txtID'])) {
    $txtID = (isset($_GET['txtID'])) ? $_GET['txtID'] : "";

    $sentencia = $conexion->prepare("DELETE FROM usuario WHERE id = :id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();

    header("Location:index.php");
    exit;
}

$sentencia = $conexion->prepare("SELECT * FROM usuario");
$sentencia->execute();
$resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include("../../templates/header.php"); ?>

<section class="container mt-4">
<main>
    <div class="card-header">
        <a class="btn btn-primary" href="crear.php" role="button">Agregar Usuario</a>
        <div class="table-sm">
            <table class="table table-light table-bordered align-middle text-center">
                <thead class='table-dark'>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Usuario</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Contraseña</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($resultado as $user) { ?>
                    <tr>
                        <td><?php echo $user["id"]; ?></td>
                        <td><?php echo $user["usuario"]; ?></td>
                        <td><?php echo $user["correo"]; ?></td>
                        <td><?php echo $user["contraseña"]; ?></td>
                        <td>
                            <a class="btn btn-info btn-sm" href="editar.php?txtID=<?= $user['id']; ?>" role="button">Editar</a>
                            <a class="btn btn-danger btn-sm" href="index.php?txtID=<?= $user['id']; ?>" role="button" onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">Borrar</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
