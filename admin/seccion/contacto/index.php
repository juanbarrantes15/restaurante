<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}
include("../../bd.php");

if (isset($_GET['atender'])) {
    $id = intval($_GET['atender']);
    $sentencia = $conexion->prepare("UPDATE contacto SET estado = 'atendido' WHERE id = ?");
    $sentencia->execute([$id]);
    header("Location: index.php");
    exit;
}

if (isset($_GET['txtID'])) {
    $txtID = intval($_GET['txtID']);
    $sentencia = $conexion->prepare("DELETE FROM contacto WHERE id = :id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    header("Location:index.php");
    exit;
}

if (isset($_GET['borrar_atendidos']) && $_GET['borrar_atendidos'] == 1) {
    $sentencia = $conexion->prepare("DELETE FROM contacto WHERE estado = 'atendido'");
    $sentencia->execute();
    header("Location: index.php");
    exit;
}

$sentencia = $conexion->prepare("SELECT * FROM contacto WHERE estado = 'pendiente' ORDER BY id ASC");
$sentencia->execute();
$pendientes = $sentencia->fetchAll(PDO::FETCH_ASSOC);

$sentencia2 = $conexion->prepare("SELECT * FROM contacto WHERE estado = 'atendido' ORDER BY id ASC");
$sentencia2->execute();
$atendidos = $sentencia2->fetchAll(PDO::FETCH_ASSOC);

$primerPendiente = !empty($pendientes) ? $pendientes[0]['id'] : null;
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Mensajes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("../../templates/header.php"); ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Mensajes</h3>
    </div>

    <?php if (!empty($pendientes)) { ?>
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Mensaje</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendientes as $contacto) { ?>
                    <tr>
                        <td><?= htmlspecialchars($contacto['id']); ?></td>
                        <td><?= htmlspecialchars($contacto['nombre']); ?></td>
                        <td><?= htmlspecialchars($contacto['correo']); ?></td>
                        <td><?= htmlspecialchars($contacto['telefono']); ?></td>
                        <td><?= htmlspecialchars($contacto['mensaje']); ?></td>
                        <td class="text-center">
                            <?php if ($contacto['id'] == $primerPendiente) { ?>
                                <a href="index.php?atender=<?= $contacto['id']; ?>" class="btn btn-success btn-sm">Atender</a>
                            <?php } else { ?>
                                <button class="btn btn-secondary btn-sm" disabled>En espera</button>
                            <?php } ?>
                            <a href="index.php?txtID=<?= $contacto['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este contacto?');">Borrar</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <div class="alert alert-info">No hay Mensajes pendientes</div>
    <?php } ?>

    <?php if (!empty($atendidos)) { ?>
        <div class="d-flex justify-content-between align-items-center mt-5 mb-2">
            <h4>Mensajes Atendidos</h4>
            <a href="index.php?borrar_atendidos=1" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas borrar todos los contactos atendidos?');">Borrar todos los atendidos</a>
        </div>

        <table class="table table-bordered table-sm">
            <thead class="table-secondary text-center">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Mensaje</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($atendidos as $contacto) { ?>
                    <tr>
                        <td><?= htmlspecialchars($contacto['id']); ?></td>
                        <td><?= htmlspecialchars($contacto['nombre']); ?></td>
                        <td><?= htmlspecialchars($contacto['correo']); ?></td>
                        <td><?= htmlspecialchars($contacto['telefono']); ?></td>
                        <td><?= htmlspecialchars($contacto['mensaje']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
