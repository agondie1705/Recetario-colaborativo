
<?php
// Ruta base del proyecto para utilizarla desde cualquier página.
// Detectar automáticamente la ruta base del proyecto.
// Detectar automáticamente la ruta base del proyecto.
    $ruta_proyecto = str_replace('\\', '/', realpath(dirname(__DIR__)));
    $document_root = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));

    $ruta_base = substr($ruta_proyecto, strlen($document_root));
    $ruta_base = '/' . trim($ruta_base, '/');

    if ($ruta_base === '/') {
        $ruta_base = '';
    }?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recetario Colaborativo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/Recetario-colaborativo/css/style.css">
    <link rel="stylesheet" href="/Recetario-colaborativo/css/responsive.css">
    <link rel="stylesheet" href="/Recetario-colaborativo/css/tema-oscuro.css">

    <!-- Ruta centralizada para cargar correctamente los estilos desde cualquier página. -->
    <link rel="stylesheet" href="<?= $ruta_base ?>.\css\styles.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container">

            <!-- El logotipo utiliza la ruta base para volver siempre a la página principal. -->
            <a class="navbar-brand d-flex align-items-center" href="<?= $ruta_base ?>/index.php">

                <img src="<?= $ruta_base ?>/img/logos/logo.svg"
                    alt="Saboria"
                    height="38">

            

            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <button type="button" id="cambiar-tema">
                Cambiar tema
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="<?= $ruta_base ?>/index.php">Inicio</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= $ruta_base ?>/pages/receta.php">Recetas</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= $ruta_base ?>/pages/crear_receta.php">Crear receta+</a>
                    </li>
   
                    <!-- Se unifican las rutas del menú para garantizar la navegación desde cualquier página. -->
                </ul>
            </div>
        </div>
    </nav>
