<?php
include("admin/bd.php");
$url_base = "http://localhost/presentacion/src/Restaurante/";

// Matriz Reserva de mesas //
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mesa_id'], $_POST['cliente'])) {
    $mesa_id = intval($_POST['mesa_id']);
    $cliente = trim($_POST['cliente']);
    if ($cliente !== "") {
        $stmt = $conexion->prepare("UPDATE mesas SET estado = 0, cliente = ? WHERE id = ?");
        $stmt->execute([$cliente, $mesa_id]);
    } else {
        $stmt = $conexion->prepare("UPDATE mesas SET estado = 1, cliente = NULL WHERE id = ?");
        $stmt->execute([$mesa_id]);
    }
    header("Location: index.php#reserva");
    exit;
}

// Reseñas //
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_resena'])) {
    $nombre = trim($_POST['nombre']);
    $opinion = trim($_POST['opinion']);

    if ($nombre !== "" && $opinion !== "") {
        $stmt = $conexion->prepare("INSERT INTO reseña (nombre, opinion) VALUES (?, ?)");
        $stmt->execute([$nombre, $opinion]);
    }
    header("Location: index.php#Reseñas");
    exit;
}
// contacto //
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_contacto'])) {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $telefono = trim($_POST['telefono']);
    $mensaje = trim($_POST['mensaje']);

    if ($nombre !== "" && $correo !== "" && $mensaje !== "") {
        $stmt = $conexion->prepare("INSERT INTO contacto (nombre, correo, telefono, mensaje, estado) VALUES (?, ?, ?, ?, 'pendiente')");
        $stmt->execute([$nombre, $correo, $telefono, $mensaje]);
    }

    header("Location: index.php#contacto");
    exit;
}
// conexiones con la base de datos //
$stmt = $conexion->query("SELECT * FROM banner ORDER BY idBanner DESC LIMIT 1");
$banner = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $conexion->query("SELECT texto FROM frases ORDER BY RAND() LIMIT 1");
$fraseAleatoria = $stmt->fetchColumn();

$stmt = $conexion->query("SELECT * FROM cheff");
$chefs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conexion->query("SELECT * FROM menu");
$platos = $stmt->fetchAll(PDO::FETCH_ASSOC);
$n = count($platos);
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($platos[$j]['precio'] > $platos[$j + 1]['precio']) {
            $temp = $platos[$j];
            $platos[$j] = $platos[$j + 1];
            $platos[$j + 1] = $temp;
        }
    }
}

$stmt = $conexion->query("SELECT * FROM menu ORDER BY precio ASC LIMIT 1");
$platoBarato = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $conexion->query("SELECT * FROM reseña ORDER BY id DESC");
$resenas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conexion->query("SELECT * FROM contacto ORDER BY id DESC LIMIT 1");
$contacto = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $conexion->query("SELECT * FROM mesas");
$mesas = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Restaurante</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base; ?>admin/login.php">Iniciar Sesión</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="#banner">Banner</a></li>
                    <li class="nav-item"><a class="nav-link" href="#cheff">Cheff</a></li>
                    <li class="nav-item"><a class="nav-link" href="#menus">Menú</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#arbolPostres">Mapa de sabores</a></li>
                    <li class="nav-item"><a class="nav-link" href="#arbolPostres">Tu Postre Ideal</a></li>
                    <li class="nav-item"><a class="nav-link" href="#Reseñas">Reseñas</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<!-- Banner -->
<section id="banner" class="container-fluid p-0">
  <div class="banner" 
        style="background: url('<?php echo $banner['link']; ?>') center/cover no-repeat; height:400px; position:relative;">
      <div class="banner-text" 
        style="position:absolute; top:50%; left:50%; transform: translate(-50%, -50%); text-align:center; color:#fff;"> 
          <h1><?php echo $banner['titulo']; ?></h1>
          <p><?php echo htmlspecialchars($fraseAleatoria); ?></p>
          <a href="#reserva" class="btn btn-primary">Reserva tu mesa</a>
      </div>
  </div>
</section>
<!-- Cheffs -->
<section id="cheff" class="container py-5">
    <h2 class="text-center mb-4 bg-dark text-white py-2 rounded">Nuestros Chefs</h2>
    <div class="row">
        <?php foreach ($chefs as $chef) { ?>
            <div class="col-md-4 d-flex">
                <div class="card w-100">
                    <img src="<?php echo $chef['foto']; ?>" class="card-img-top" alt="Chef <?php echo htmlspecialchars($chef['nombre']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $chef['nombre']; ?></h5>
                        <p class="card-text"><strong>Especialidad:</strong> <?php echo $chef['especialidades']; ?></p>
                        <p class="card-text"><?php echo $chef['descripcion']; ?></p>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</section>
<!-- Busqueda de platillo -->
<section id="busqueda" class="container my-5">
    <h2 class="text-center mb-4 bg-dark text-white py-2 rounded">Busca tu Plato con los ingredientes que te gustaria</h2>
    <form method="GET" class="text-center mb-4">
        <input type="text" name="buscar" placeholder="Ej: pollo, papa, arroz" class="form-control w-50 d-inline">
        <button type="submit" class="btn btn-primary ms-2">Buscar</button>
    </form>

    <?php
    if (!empty($_GET['buscar'])) {
        $palabra = strtolower(trim($_GET['buscar']));
        $stmt = $conexion->query("SELECT * FROM menu");
        $platos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $resultados = [];

        foreach ($platos as $plato) {
            if (strpos(strtolower($plato['nombre']), $palabra) !== false ||
                strpos(strtolower($plato['ingredientes']), $palabra) !== false) {
                $resultados[] = $plato;
            }
        }

        if (empty($resultados)) {
            echo "<p class='text-center text-muted'>No se encontraron resultados para <b>$palabra</b>.</p>";
        } else {
            echo "<div class='row'>";
            foreach ($resultados as $p) {
                echo "
                <div class='col-md-3 mb-3 d-flex'>
                    <div class='card w-100'>
                        <img src='{$p['foto']}' class='card-img-top' alt='{$p['nombre']}'>
                        <div class='card-body'>
                            <h5 class='card-title'>{$p['nombre']}</h5>
                            <p class='card-text small'><strong>Precio:</strong> \${$p['precio']}</p>
                        </div>
                    </div>
                </div>";
            }
            echo "</div>";
        }
    }
    ?>
</section>
<!-- Menu -->
<section id="menus" class="container mt-5">
    <h2 class="text-center mb-4 bg-dark text-white py-2 rounded">Nuestro Menú</h2>
    <?php if (!empty($platoBarato)): ?>
        <div class="alert alert-success text-center">
            Plato más económico: 
            <strong><?php echo htmlspecialchars($platoBarato['nombre']); ?></strong> —
            $<?php echo number_format($platoBarato['precio'], 0, ',', '.'); ?>
        </div>
        <?php endif; ?>
    <br>
    <div class="row row-cols-1 row-cols-md-4 g-4">
        <?php foreach ($platos as $plato) { ?>
            <div class="col d-flex">
                <div class="card h-100">
                    <img src="<?php echo $plato['foto']; ?>" alt="<?php echo $plato['nombre']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $plato['nombre']; ?></h5>
                        <p class="card-text small"><strong>Ingredientes:</strong> <?php echo $plato['ingredientes']; ?></p>
                        <p class="card-text"><strong>Precio:</strong> $<?php echo $plato['precio']; ?></p>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</section>
<!-- Arbol de sabores -->
<section id="arbolPostres" class="container my-5">
    <h2 class="text-center mb-4 bg-dark text-white py-2 rounded">Mapa de Sabores</h2>

    <?php
    $saborSeleccionado = $_GET['sabor'] ?? null;
    $platosFiltrados = [];

    if ($saborSeleccionado) {
        $stmt = $conexion->prepare("SELECT * FROM menu WHERE sabor = ?");
        $stmt->execute([$saborSeleccionado]);
        $platosFiltrados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $grafoSabores = [];
        foreach ($platosFiltrados as $plato1) {
            $grafoSabores[$plato1['id']] = [];
            foreach ($platosFiltrados as $plato2) {
                if ($plato1['id'] !== $plato2['id']) {
                    $grafoSabores[$plato1['id']][] = $plato2['id'];
                }
            }
        }
    }
    ?>

    <div class="text-center mb-4">
        <a href="index.php?sabor=dulce#arbolPostres" class="btn btn-primary mx-2">Dulce</a>
        <a href="index.php?sabor=salado#arbolPostres" class="btn btn-primary mx-2">Salado</a>
        <a href="index.php?sabor=acido#arbolPostres" class="btn btn-primary mx-2">Ácido</a>
        <a href="index.php?sabor=picante#arbolPostres" class="btn btn-primary mx-2">Picante</a>
    </div>

    <?php if ($saborSeleccionado): ?>
        <h4 class="text-center mb-3">Platos relacionados (<?php echo ucfirst($saborSeleccionado); ?>):</h4>
        <?php if (empty($platosFiltrados)): ?>
            <p class="text-center text-muted">No hay platos registrados con este sabor por el momento.</p>
        <?php else: ?>
            <div class="row justify-content-center">
                <?php foreach ($platosFiltrados as $plato): ?>
                    <div class="col-md-4 mb-3 d-flex">
                        <div class="card w-100">
                            <img src="<?php echo $plato['foto']; ?>" class="card-img-top" alt="<?php echo $plato['nombre']; ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $plato['nombre']; ?></h5>
                                <p class="card-text small"><strong>Ingredientes:</strong> <?php echo $plato['ingredientes']; ?></p>
                                <p class="card-text"><strong>Precio:</strong> $<?php echo $plato['precio']; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>
<!-- Grafo de postres -->
<section id="arbolPostres" class="container my-5">
    <h2 class="text-center mb-4 bg-dark text-white py-2 rounded">Descubre tu Postre Ideal</h2>

    <?php
    function mostrarPregunta($paso = 'inicio', $respuesta = null) {
        $preguntas = [
            'inicio' => [
                'pregunta' => '¿Prefieres un postre frío o caliente?',
                'opciones' => [
                    'frio' => ['texto' => 'Frío', 'color' => 'primary'],
                    'caliente' => ['texto' => 'Caliente', 'color' => 'danger']
                ]
            ],
            'frio' => [
                'pregunta' => '¿Te gustan los postres frutales o cremosos?',
                'opciones' => [
                    'frutal' => ['texto' => 'Frutal', 'color' => 'success'],
                    'cremoso' => ['texto' => 'Cremoso', 'color' => 'warning']
                ]
            ],
            'caliente' => [
                'pregunta' => '¿Prefieres con chocolate o sin chocolate?',
                'opciones' => [
                    'chocolate' => ['texto' => 'Con chocolate', 'color' => 'dark'],
                    'sin_chocolate' => ['texto' => 'Sin chocolate', 'color' => 'light']
                ]
            ]
        ];

        $resultados = [
            'frutal' => 'Tu postre ideal es un delicioso <b>Helado de frutas</b>.',
            'cremoso' => 'Tu postre ideal es un suave <b>Cheesecake de fresa</b>.',
            'chocolate' => 'Tu postre ideal es un <b>Brownie tibio con helado</b>.',
            'sin_chocolate' => 'Tu postre ideal es un <b>Café con postre casero</b>.'
        ];

        if (isset($resultados[$respuesta])) {
            echo "<div class='text-center'>
                    <div class='alert alert-success mt-4' style='font-size:1.2em;'>{$resultados[$respuesta]}</div>
                    <form method='POST' action='index.php#arbolPostres' class='d-inline'>
                        <input type='hidden' name='reset' value='1'>
                        <button type='submit' class='btn btn-secondary mt-3'>Volver a empezar</button>
                    </form>
                  </div>";
            return;
        }

        if (isset($preguntas[$paso])) {
            echo "<div class='text-center'>
                    <form method='POST' class='d-inline-block text-center' action='index.php#arbolPostres'>
                        <p class='mb-3'>{$preguntas[$paso]['pregunta']}</p>";

            foreach ($preguntas[$paso]['opciones'] as $clave => $info) {
                echo "<button name='respuesta' value='{$clave}' class='btn btn-{$info['color']} mx-2'>{$info['texto']}</button>";
            }

            echo "<input type='hidden' name='paso' value='{$paso}'>";
            echo "</form></div>";
        }
    }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])) {
            $_POST = [];
        }
        
        $paso = $_POST['paso'] ?? 'inicio';
        $respuesta = $_POST['respuesta'] ?? null;
        
        if ($paso == 'inicio' && $respuesta == 'frio') {
        mostrarPregunta('frio');
    } elseif ($paso == 'inicio' && $respuesta == 'caliente') {
        mostrarPregunta('caliente');
    } else {
        mostrarPregunta($paso, $respuesta);
    }
    ?>
</section>
<!-- Reservas -->
<section id="reserva" class="container my-5">
    <h2 class="text-center mb-4 bg-dark text-white py-2 rounded">Reserva tu Mesa</h2>
    <p class="text-center text-muted">Haz clic en una mesa disponible para reservarla. Para cancelar llama al numero en contacto.
    </p>
    <div class="d-flex justify-content-center">
        <?php if (empty($mesas)) : ?>
            <p class="text-center text-danger">No hay mesas disponibles por el momento.</p>
        <?php else: ?>
            <table class="table table-bordered text-center" style="width:auto;">
                <tbody>
                    <?php
                    $filas = max(array_column($mesas, 'fila'));
                    $columnas = max(array_column($mesas, 'columna'));

                    for ($f = 1; $f <= $filas; $f++): ?>
                        <tr>
                            <?php for ($c = 1; $c <= $columnas; $c++): ?>
                                <?php
                                $mesa = array_filter($mesas, fn($m) => $m['fila'] == $f && $m['columna'] == $c);
                                $mesa = array_shift($mesa);
                                ?>
                                <?php if ($mesa['estado'] == 1): ?>
                                    <td>
                                        <form method="POST">
                                            <input type="hidden" name="mesa_id" value="<?php echo $mesa['id']; ?>">
                                            <input type="text" name="cliente" placeholder="Tu nombre" required class="form-control mb-1">
                                            <button type="submit" class="btn btn-success btn-sm w-100">
                                                Mesa <?php echo $f . '-' . $c; ?>
                                            </button>
                                        </form>
                                    </td>
                                <?php else: ?>
                                    <td>
                                        <button class="btn btn-danger btn-sm w-100" disabled>
                                            Ocupada
                                            <?php if (!empty($mesa['cliente'])): ?>
                                                <br>(<?php echo $mesa['cliente']; ?>)
                                            <?php endif; ?>
                                        </button>
                                    </td>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>
<!-- Reseñas -->
<section id="Reseñas" class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-4 bg-dark text-white py-2 rounded">Reseñas</h2>

        <div class="row justify-content-center mb-5">
            <div class="col-md-8">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Tu nombre</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="opinion" class="form-label">Tu opinión</label>
                        <textarea name="opinion" id="opinion" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" name="enviar_resena" class="btn btn-primary">Enviar reseña</button>
                </form>
            </div>
        </div>

        <div class="row">
            <?php foreach ($resenas as $resena) { ?>
                <div class="col-md-6 d-flex">
                    <div class="card mb-4 w-100">
                        <div class="card-body">
                            <p class="card-text">“<?php echo $resena['opinion']; ?>”</p>
                            <div class="card-footer text-muted"><?php echo $resena['nombre']; ?></div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
<!-- Contacto -->
<section id="contacto" class="container my-2 pb-2">
    <h2 class="text-center mb-4 bg-dark text-white py-2 rounded">Contáctanos</h2>
    <p class="text-center text-muted mb-4">Si tienes alguna duda o comentario envianos un mensaje y te responderemos pronto.</p>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Tu nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>

                <div class="mb-3">
                    <label for="correo" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="correo" name="correo" required>
                </div>

                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono">
                </div>

                <div class="mb-3">
                    <label for="mensaje" class="form-label">Mensaje</label>
                    <textarea class="form-control" id="mensaje" name="mensaje" rows="4" required></textarea>
                </div>

                <button type="submit" name="enviar_contacto" class="btn btn-primary w-100">Enviar mensaje</button>
            </form>
        </div>
    </div>
</section>

<?php include("admin/templates/footer.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>