
<?php
// Detectar automáticamente la ruta base del proyecto
// para poder utilizarla desde cualquier página.

// Obtener la ruta absoluta de la carpeta principal del proyecto
// y sustituir las barras invertidas por barras normales.
$ruta_proyecto = str_replace('\\', '/', realpath(dirname(__DIR__)));

// Obtener la ruta absoluta de la carpeta raíz del servidor web
// y normalizar también sus separadores.
$document_root = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));

// Calcular la ruta relativa del proyecto respecto a la raíz del servidor.
$ruta_base = substr($ruta_proyecto, strlen($document_root));

// Añadir una barra al principio y eliminar las barras sobrantes.
$ruta_base = '/' . trim($ruta_base, '/');

// Si el proyecto está directamente en la raíz del servidor,
// dejar la ruta base vacía.
if ($ruta_base === '/') {
    $ruta_base = '';
}
?>

<!-- Declaración del tipo de documento HTML. -->
<!DOCTYPE html>

<!-- Inicio del documento e indicación del idioma español. -->
<html lang="es">

<head>

    <!-- Permitir la correcta visualización de caracteres especiales. -->
    <meta charset="UTF-8">

    <!-- Adaptar el diseño a diferentes tamaños de pantalla. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Título que aparece en la pestaña del navegador. -->
    <title>Recetario Colaborativo</title>

    <!-- Cargar las tipografías Inter y Poppins desde Google Fonts. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

    <!-- Cargar la hoja de estilos de Bootstrap desde su CDN. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Cargar los estilos generales del proyecto utilizando la ruta base. -->
    <link rel="stylesheet" href="<?= $ruta_base ?>/css/styles.css">

    <!-- Cargar los estilos específicos para adaptar la web a dispositivos móviles. -->
    <link rel="stylesheet" href="<?= $ruta_base ?>/css/responsive.css">

    <!-- Cargar los estilos encargados de gestionar el tema oscuro. -->
    <link rel="stylesheet" href="<?= $ruta_base ?>/css/tema-oscuro.css">

</head>

<!-- Inicio del contenido visible de la página. -->
<body>

    <!-- Barra de navegación principal de la aplicación. -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container">

            <!-- Logotipo de Saboria que permite volver a la página principal. -->
            <a class="navbar-brand d-flex align-items-center" href="<?= $ruta_base ?>/index.php">

                <!-- Imagen del logotipo de la aplicación. -->
                <img src="<?= $ruta_base ?>/img/logos/logo.svg"
                    alt="Saboria"
                    height="38">

            </a>

            <!-- Contenedor de los botones situados a la derecha del header. -->
            <div class="d-flex align-items-center ms-auto">

                <!-- Botón que permite alternar entre el tema claro y el oscuro. -->
                <button type="button" id="cambiar-tema" class="btn btn-primary me-2">
                    ☾
                </button>

                <!-- Botón que permite desplegar el menú en dispositivos pequeños. -->
                <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav"
                    aria-controls="navbarNav"
                    aria-expanded="false"
                    aria-label="Abrir navegación">

                    <!-- Icono del botón desplegable de Bootstrap. -->
                    <span class="navbar-toggler-icon"></span>

                </button>

            </div>

            <!-- Contenedor del menú de navegación desplegable. -->
            <div class="collapse navbar-collapse" id="navbarNav">

                <!-- Lista de enlaces de navegación alineados a la derecha. -->
                <ul class="navbar-nav ms-auto">

                    <!-- Enlace para acceder a la página principal. -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $ruta_base ?>/index.php">Inicio</a>
                    </li>

                    <!-- Enlace para consultar el listado de recetas. -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $ruta_base ?>/pages/receta.php">Recetas</a>
                    </li>

                    <!-- Enlace para acceder al formulario de creación de recetas. -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $ruta_base ?>/pages/crear_receta.php">Crear receta+</a>
                    </li>

                    <!-- Los enlaces utilizan la ruta base del proyecto
                         para funcionar correctamente desde cualquier página. -->

                </ul>

            </div>

        </div>

    </nav>
</body>
</html>
