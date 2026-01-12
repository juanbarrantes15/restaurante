<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}
?>

<!doctype html>
<html lang="es">
<head>
    <title>Frases</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
          crossorigin="anonymous" />
</head>
<body>

<?php 
include("../../bd.php"); 

if (isset($_GET['txtID'])) {
    $txtID = $_GET['txtID'] ?? "";

    $sentencia = $conexion->prepare("DELETE FROM frases WHERE idFrase = :idFrase");
    $sentencia->bindParam(":idFrase", $txtID);
    $sentencia->execute();

    header("Location:index.php");
    exit;
}

$sentencia = $conexion->prepare("SELECT * FROM frases");
$sentencia->execute();
$resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

include("../../templates/header.php"); 
?>

<section class="container mt-4">

    <main>
        <div class="card-header d-flex justify-content-between align-items-center">
            <a class="btn btn-primary" href="crear.php" role="button">Agregar frase</a>
        </div>

        <div class="table-responsive">
            <table class="table table-light table-striped mt-3">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Texto</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultado as $value): ?>
                        <tr>
                            <td><?= $value["idFrase"]; ?></td>
                            <td><?= htmlspecialchars($value["texto"]); ?></td>
                            <td>
                                <a class="btn btn-info btn-sm" href="editar.php?txtID=<?= $value['idFrase']; ?>">Editar</a>
                                <a class="btn btn-danger btn-sm" href="index.php?txtID=<?= $value['idFrase']; ?>" onclick="return confirm('¿Seguro que deseas eliminar esta frase?');">Borrar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</section>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>
</html>
