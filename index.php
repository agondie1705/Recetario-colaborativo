
<!-- Pendiente de incorporar la barra de búsqueda definida en los wireframes de la página de inicio,
para mantener la correspondencia entre el diseño documentado y la interfaz implementada. -->

<?php

// Definir una constante para permitir el acceso a los archivos protegidos.
define('ACCESO_PERMITIDO', true);

// Incluir la conexión con la base de datos y las funciones generales.
require_once './includes/conexion.php';
require_once './includes/funciones.php';

try {

    // Recoger el texto introducido en el buscador.
    // Si no se recibe ningún valor, se asigna una cadena vacía.
    $busqueda = trim($_GET['buscar'] ?? '');

    // Recoger la categoría seleccionada.
    $categoria = $_GET['categoria'] ?? '';

    // Comprobar que el identificador de la categoría contiene únicamente números.
    if ($categoria !== '' && !ctype_digit($categoria)) {

        // Si el valor no es válido, se deja la categoría vacía.
        $categoria = '';

    }

    // Obtener todas las categorías disponibles en la base de datos.
    $categorias = obtenerCategorias($pdo);

    // Consultar las tres primeras recetas para mostrarlas como destacadas.
    $sql = "SELECT
                id_receta,
                nombre,
                imagen
            FROM receta
            ORDER BY id_receta ASC
            LIMIT 3";

    // Ejecutar la consulta y recuperar los resultados.
    $consulta = $pdo->query($sql);
    $recetas = $consulta->fetchAll();

} catch (PDOException $e) {

    // Registrar el error en el sistema sin mostrar información técnica al usuario.
    error_log('Error al recuperar las recetas destacadas: ' . $e->getMessage());

    // Inicializar un array vacío para evitar errores al mostrar las recetas.
    $recetas = [];

    // Guardar un mensaje de error para mostrarlo en la página.
    $error = 'No se pudieron cargar las recetas destacadas.';

}

?>

<!-- Incluir la cabecera común de la aplicación. -->
<?php include './includes/header.php'; ?>


<!-- Sección principal de bienvenida con el buscador y el vídeo. -->
<section class="hero container">

    <div class="row align-items-center g-5">

        <!-- Columna izquierda: presentación de Saboria y buscador. -->
        <div class="col-lg-6 hero-contenido">

            <!-- Etiqueta introductoria de la página principal. -->
            <span class="hero-etiqueta">DESCUBRE NUEVAS RECETAS</span>

            <!-- Nombre principal de la aplicación. -->
            <h1>Saboria</h1>

            <!-- Texto descriptivo de la plataforma. -->
            <p class="lead">
                Descubre, crea y comparte recetas de cocina.
                Encuentra inspiración para tus próximos platos.
            </p>

            <!-- Título que introduce el formulario de búsqueda. -->
            <h2>¿Qué te apetece cocinar?</h2>

            <!-- Formulario que envía los filtros a la página de recetas mediante GET. -->
            <form method="GET" action="./pages/receta.php" class="formulario-busqueda mb-4">

                <div class="mb-3">

                    <!-- Campo para introducir el nombre de la receta que se desea buscar. -->
                    <label for="buscar" class="form-label">Buscar receta -></label>

                    <!-- Mantener el texto introducido después de enviar el formulario. -->
                    <input type="text" name="buscar" id="buscar" class="form-control" placeholder="Ejemplo: Tortitas" value="<?= escapar($busqueda) ?>">

                </div>

                <div class="mb-3">

                    <!-- Selector para filtrar las recetas por categoría. -->
                    <label for="categoria" class="form-label">Categoría</label>

                    <select name="categoria" id="categoria" class="form-select">

                        <!-- Opción para mostrar recetas de todas las categorías. -->
                        <option value="">Todas las categorías</option>

                        <!-- Recorrer las categorías obtenidas de la base de datos. -->
                        <?php foreach ($categorias as $cat): ?>

                            <option
                                value="<?= (int) $cat['id_categoria'] ?>"
                                <?= (string) $categoria === (string) $cat['id_categoria'] ? 'selected' : '' ?>
                            >
                                <!-- Mostrar el nombre de cada categoría. -->
                                <?= escapar($cat['nombre_categoria']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <!-- Botón para enviar los criterios de búsqueda. -->
                <button type="submit" class="btn btn-primary w-100">
                    Buscar recetas
                </button>

            </form>

            <!-- Botones de acceso directo a las principales funciones. -->
            <div class="hero-botones">

                <!-- Enlace para consultar todas las recetas. -->
                <a href="./pages/receta.php" class="btn btn-primary">
                    Ver recetas
                </a>

                <!-- Enlace para acceder al formulario de creación de recetas. -->
                <a href="./pages/crear_receta.php" class="btn btn-outline-primary">
                    Crear receta +
                </a>

            </div>

        </div>

        <!-- Columna derecha: vídeo de presentación de la aplicación. -->
        <div class="col-lg-6">

            <div class="hero-video">

                <!-- Vídeo en bucle, silenciado y preparado para reproducirse en dispositivos móviles. -->
                <video autoplay muted loop playsinline controls preload="metadata">

                    <!-- Ruta del archivo de vídeo almacenado en la carpeta video. -->
                    <source src="./video/saboria.mp4" type="video/mp4">

                    <!-- Mensaje alternativo para navegadores que no admitan la reproducción de vídeo. -->
                    Tu navegador no admite la reproducción de vídeo.

                </video>

            </div>

        </div>

    </div>

</section>


<!-- Sección donde se muestran las recetas destacadas. -->
<section class="container mt-5">

    <h2 class="text-center mb-4">Recetas destacadas</h2>

    <!-- Comprobar si se ha producido un error al consultar las recetas. -->
    <?php if (!empty($error)): ?>

        <!-- Mostrar el mensaje de error. -->
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>

    <!-- Comprobar si no hay recetas disponibles. -->
    <?php elseif (empty($recetas)): ?>

        <!-- Mostrar un aviso cuando todavía no existen recetas. -->
        <div class="alert alert-info">Todavía no hay recetas disponibles.</div>

    <!-- Si existen recetas, recorrerlas y mostrarlas. -->
    <?php else: ?>

        <div class="row g-4">

            <!-- Generar una tarjeta por cada receta recuperada de la base de datos. -->
            <?php foreach ($recetas as $receta): ?>

                <div class="col-md-4">

                    <div class="card h-100">

                        <!-- Mostrar la imagen únicamente si la receta tiene una imagen asociada. -->
                        <?php if (!empty($receta['imagen'])): ?>

                            <img src="<?= htmlspecialchars($receta['imagen']) ?>" class="card-img-top" alt="<?= htmlspecialchars($receta['nombre']) ?>">

                        <?php endif; ?>

                        <div class="card-body">

                            <!-- Mostrar el nombre de la receta. -->
                            <h5 class="card-title"><?= htmlspecialchars($receta['nombre']) ?></h5>

                            <!-- Enlace al detalle de la receta utilizando su identificador. -->
                            <a href="./pages/detalle_receta.php?id=<?= (int) $receta['id_receta'] ?>" class="btn btn-primary">Ver detalle -></a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>


<!-- Incluir el pie de página común de la aplicación. -->
<?php include './includes/footer.php'; ?>
