<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}

include("../../bd.php");

if (isset($_GET['txtID'])) {
    $txtID = intval($_GET['txtID']);
    $sentencia = $conexion->prepare("DELETE FROM `reseña` WHERE id = :id");
    $sentencia->bindParam(":id", $txtID, PDO::PARAM_INT);
    $sentencia->execute();
    header("Location:index.php");
    exit;
}

$stmt = $conexion->query("SELECT * FROM `reseña` ORDER BY id DESC");
$resenas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Administrador de Reseñas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include("../../templates/header.php"); ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <a class="btn btn-primary" href="crear.php" role="button">Agregar Reseña</a>
    </div>

    <table class="table table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Opinión</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resenas as $resena): ?>
                <tr>
                    <td><?= $resena['id']; ?></td>
                    <td><?= htmlspecialchars($resena['nombre']); ?></td>
                    <td><?= htmlspecialchars($resena['opinion']); ?></td>
                    <td>
                        <a class="btn btn-info btn-sm" href="editar.php?txtID=<?= $resena['id']; ?>" role="button">Editar</a>
                        <a class="btn btn-danger btn-sm" href="index.php?txtID=<?= $resena['id']; ?>" role="button" onclick="return confirm('¿Seguro que deseas eliminar esta reseña?');">Borrar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
