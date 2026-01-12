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
    <title>Administrar Mesas</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        crossorigin="anonymous"
    />
</head>
<body>
<?php 
include("../../bd.php");

$stmt = $conexion->query("SELECT * FROM mesas ORDER BY id ASC");
$mesas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include("../../templates/header.php"); ?>

<div class="container mt-4">
    <a href="crear.php" class="btn btn-primary mb-3">Agregar Mesa</a>
    <table class="table table-light table-bordered align-middle text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Estado</th>
                <th>Fila</th>
                <th>Columna</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mesas as $mesa): ?>
                <tr>
                    <td><?php echo $mesa['id']; ?></td>
                    <td><?php echo $mesa['cliente'] ?: "—"; ?></td>
                    <td>
                        <?php echo $mesa['estado'] == 1 ? "Libre" : "Ocupada"; ?>
                    </td>
                    <td><?php echo $mesa['fila']; ?></td>
                    <td><?php echo $mesa['columna']; ?></td>
                    <td>
                        <a href="editar.php?id=<?php echo $mesa['id']; ?>" class="btn btn-info btn-sm">Editar</a>
                        <a href="cancelar.php?id=<?php echo $mesa['id']; ?>" class="btn btn-danger btn-sm">Cancelar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
