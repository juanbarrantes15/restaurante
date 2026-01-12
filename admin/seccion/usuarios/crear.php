<!doctype html>
<html lang="es">
<head>
    <title>Crear Usuario</title>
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
    $usuario     = $_POST['usuario'];
    $contrasena  = $_POST['contrasena'];
    $correo      = $_POST['correo'];

    $contrasenaHash = password_hash($contrasena, PASSWORD_BCRYPT);

    $sentencia = $conexion->prepare("INSERT INTO usuario 
    (usuario, contraseña, correo) 
    VALUES (:usuario, :contrasena, :correo)");

    $sentencia->bindParam(":usuario", $usuario);
    $sentencia->bindParam(":contrasena", $contrasenaHash);
    $sentencia->bindParam(":correo", $correo);

    $sentencia->execute();

    header("Location:index.php");
    
}
?>

<section class="container mt-4">
    <main>
        <div class="card">
            <div class="card-header">Agregar Usuario</div>
            <div class="card-body">
                <form action="" method="post">

                    <div class="mb-3">
                        <label for="usuario" class="form-label">Usuario:</label>
                        <input type="text" class="form-control" name="usuario" id="usuario"
                               placeholder="Escriba el nombre de usuario" required />
                    </div>

                    <div class="mb-3">
                        <label for="contrasena" class="form-label">Contraseña:</label>
                        <input type="password" class="form-control" name="contrasena" id="contrasena"
                               placeholder="Escriba la contraseña" required />
                    </div>

                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo:</label>
                        <input type="email" class="form-control" name="correo" id="correo"
                               placeholder="Escriba el correo" required />
                    </div>

                    <button type="submit" class="btn btn-success">Crear Usuario</button>
                    <a class="btn btn-danger" href="index.php" role="button">Cancelar</a>
                </form>
            </div>
        </div>
    </main>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
