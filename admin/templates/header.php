<?php
$url_base = "http://localhost/presentacion/src/Restaurante/admin";
?>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    
                    <?php if (!isset($_SESSION['usuario'])): ?>
                        <li class="nav-item">
                            <a class="nav-link active" href="<?php echo $url_base; ?>/login.php">Iniciar Sesión</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="<?php echo $url_base; ?>/logout.php">Cerrar Sesión</a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base; ?>/seccion/banner/index.php">Banner</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base; ?>/seccion/frases/index.php">Frases</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base; ?>/seccion/cheff/index.php">Cheff</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base; ?>/seccion/menu/index.php">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base; ?>/seccion/reservas/index.php">Reservas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base; ?>/seccion/resenas/index.php">Reseñas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base; ?>/seccion/contacto/index.php">Contacto</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base; ?>/seccion/usuarios/index.php">Usuarios</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
