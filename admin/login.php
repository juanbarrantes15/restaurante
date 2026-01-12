<?php
session_start();
require_once "bd.php"; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $sentencia = $conexion->prepare("SELECT * FROM usuario WHERE usuario = :usuario LIMIT 1");
    $sentencia->bindParam(":usuario", $usuario);
    $sentencia->execute();
    $registro = $sentencia->fetch(PDO::FETCH_ASSOC);

    if ($registro) {
    if (password_verify($password, $registro['contraseña'])) {
        $_SESSION['usuario'] = $registro['usuario'];
        header("Location: index.php");
        exit;
    }
    if ($password === $registro['contraseña']) {
        $_SESSION['usuario'] = $registro['usuario'];
        header("Location: index.php");
        exit;
    }

    $error = "Usuario o contraseña incorrectos";
}

}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <br>
                <div class="card shadow text-center">
                    <div class="card-header bg-dark text-white">Inicio de Sesión</div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        <form method="post">
                            <div class="mb-3">
                                <input type="text" class="form-control" name="usuario" placeholder="Usuario" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" name="password" placeholder="Contraseña" required>
                            </div>
                            <button type="submit" class="btn btn-primary ">Ingresar</button>
                            <a href="../index.php" class="btn btn-danger ">Cancelar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
