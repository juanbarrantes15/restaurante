<?php
include("../../templates/header.php");
include("../../bd.php");

$txtID = "";
$usuario = "";
$correo = "";
$contraseña = "";

if (isset($_GET['txtID'])) {
    $txtID = $_GET['txtID'];
    $sentencia = $conexion->prepare("SELECT * FROM usuario WHERE id=:id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    $registro = $sentencia->fetch(PDO::FETCH_ASSOC);

    if ($registro) {
        $usuario    = $registro["usuario"];
        $correo     = $registro["correo"];
        $contraseña = $registro["contraseña"];
    }
}

if ($_POST) {
    $txtID      = $_POST["txtID"];
    $usuario    = $_POST["usuario"];
    $correo     = $_POST["correo"];
    $contraseña = $_POST["contraseña"];

    $sentencia = $conexion->prepare("UPDATE usuario 
        SET usuario=:usuario, correo=:correo, contraseña=:clave
        WHERE id=:id");

    $sentencia->bindParam(":usuario", $usuario);
    $sentencia->bindParam(":correo", $correo);
    $sentencia->bindParam(":clave", $contraseña);
    $sentencia->bindParam(":id", $txtID);

    $sentencia->execute();

    header("Location:index.php");
}
?>
<!doctype html>
<html lang="es">
<head>
    <title>Editar Usuario</title>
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
        <div class="card-header bg-primary text-white">Editar Usuario</div>
        <div class="card-body">
            <form method="post">
                <input type="hidden" name="txtID" value="<?php echo htmlspecialchars($txtID); ?>">

                <div class="mb-3">
                    <label for="usuario" class="form-label">Usuario:</label>
                    <input type="text" class="form-control" name="usuario" id="usuario"
                           value="<?php echo htmlspecialchars($usuario); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="correo" class="form-label">Correo:</label>
                    <input type="email" class="form-control" name="correo" id="correo"
                           value="<?php echo htmlspecialchars($correo); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="contraseña" class="form-label">Contraseña:</label>
                    <input type="text" class="form-control" name="contraseña" id="contraseña"
                           value="<?php echo htmlspecialchars($contraseña); ?>" required>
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
