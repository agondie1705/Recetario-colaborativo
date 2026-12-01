
<?php

// Definir una constante para permitir el acceso a los archivos protegidos.
define('ACCESO_PERMITIDO', true);

// Incluir la conexión con la base de datos.
require_once __DIR__ . '/../includes/conexion.php';

// Incluir las funciones auxiliares de la aplicación.
require_once __DIR__ . '/../includes/funciones.php';

// Calcular automáticamente la ruta base del proyecto.
$ruta_proyecto = str_replace('\\', '/', realpath(dirname(__DIR__)));
$document_root = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));

$ruta_base = substr($ruta_proyecto, strlen($document_root));
$ruta_base = '/' . trim($ruta_base, '/');

if ($ruta_base === '/') {
    $ruta_base = '';
}

try {

    // Recuperar el texto introducido en el buscador.
    $busqueda = trim($_GET['buscar'] ?? '');

    // Recuperar la categoría seleccionada.
    $categoria = $_GET['categoria'] ?? '';

    // Comprobar que el identificador de categoría contiene únicamente números.
    if ($categoria !== '' && !ctype_digit($categoria)) {
        $categoria = '';
    }

    // Recuperar todas las categorías disponibles.
    $categorias = obtenerCategorias($pdo);

    // Recuperar las recetas aplicando los filtros.
    $recetas = obtenerRecetas($pdo, $busqueda, $categoria);

} catch (PDOException $e) {

    // Registrar el error técnico en los registros del servidor.
    error_log('Error al recuperar las recetas: ' . $e->getMessage());

    // Mostrar un mensaje de error al usuario.
    $error = 'No se pudieron cargar las recetas.';
}

// Incluir la cabecera común de la aplicación.
include __DIR__ . '/../includes/header.php';

?>

<!-- Contenedor principal de la página de recetas. -->
<main class="container mt-5">

    <!-- Título principal acompañado del GIF animado de la sartén. -->
    <div class="d-flex justify-content-center align-items-center gap-3 mb-4">
        <h1 class="mb-0">Nuestras recetas</h1>

        <img src="<?= $ruta_base ?>/img/gif/giftsarten.gif"
             alt="Sartén cocinando"
             class="sarten-animada">
    </div>

    <!-- Formulario de búsqueda de recetas mediante GET. -->
    <form method="GET" action="receta.php" class="mb-4">

        <!-- Fila de Bootstrap para organizar los campos del formulario. -->
        <div class="row g-3">

            <!-- Columna del buscador de recetas. -->
            <div class="col-md-6">

                <label for="buscar" class="form-label">Buscar receta</label>

                <!-- Campo para introducir el nombre o texto que se desea buscar.
                     Se conserva el texto introducido anteriormente. -->
                <input type="text"
                       name="buscar"
                       id="buscar"
                       class="form-control"
                       placeholder="Ejemplo: Tortitas"
                       value="<?= escapar($busqueda) ?>">

            </div>

            <!-- Columna del selector de categorías. -->
            <div class="col-md-4">

                <label for="categoria" class="form-label">Categoría</label>

                <select name="categoria" id="categoria" class="form-select">

                    <!-- Opción para mostrar recetas de todas las categorías. -->
                    <option value="">Todas las categorías</option>

                    <!-- Recorrer las categorías recuperadas de la base de datos. -->
                    <?php foreach ($categorias as $cat): ?>

                        <!-- Mantener seleccionada la categoría elegida anteriormente. -->
                        <option
                            value="<?= (int) $cat['id_categoria'] ?>"
                            <?= (string) $categoria === (string) $cat['id_categoria'] ? 'selected' : '' ?>>

                            <?= escapar($cat['nombre_categoria']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- Columna del botón de búsqueda. -->
            <div class="col-md-2 d-flex align-items-end">

                <!-- Enviar el formulario para aplicar los filtros seleccionados. -->
                <button type="submit" class="btn btn-primary w-100">
                    Buscar
                </button>

            </div>

        </div>

    </form>

    <!-- Comprobar si se ha recibido un mensaje mediante la URL. -->
    <?php if (isset($_GET['mensaje'])): ?>

        <!-- Mostrar un mensaje si se ha creado una receta correctamente. -->
        <?php if ($_GET['mensaje'] === 'creada'): ?>

            <div class="alert alert-success">
                La receta se ha creado correctamente.
            </div>

        <!-- Mostrar un mensaje si se ha eliminado una receta correctamente. -->
        <?php elseif ($_GET['mensaje'] === 'eliminada'): ?>

            <div class="alert alert-success">
                La receta se ha eliminado correctamente.
            </div>

        <!-- Mostrar un mensaje si se ha editado una receta correctamente. -->
        <?php elseif ($_GET['mensaje'] === 'actualizada'): ?>

            <div class="alert alert-success">
                La receta se ha actualizado correctamente.
            </div>

        <?php endif; ?>

    <?php endif; ?>

    <!-- Comprobar si se ha producido algún error al recuperar las recetas. -->
    <?php if (!empty($error)): ?>

        <div class="alert alert-danger"><?= escapar($error) ?></div>

    <!-- Comprobar si la búsqueda no ha devuelto ninguna receta. -->
    <?php elseif (empty($recetas)): ?>

        <div class="alert alert-info">
            No se han encontrado recetas con esos filtros.
        </div>

    <!-- Si existen recetas, mostrar sus tarjetas. -->
    <?php else: ?>

        <!-- Fila de Bootstrap para organizar las tarjetas de recetas. -->
        <div class="row g-4">

            <!-- Recorrer todas las recetas recuperadas de la base de datos. -->
            <?php foreach ($recetas as $receta): ?>

                <!-- Cada receta ocupa una columna de la cuadrícula. -->
                <div class="col-md-4">

                    <!-- Tarjeta de Bootstrap que contiene la información de la receta. -->
                    <div class="card h-100">

                        <!-- Comprobar si la receta tiene una imagen asociada. -->
                        <?php if (!empty($receta['imagen'])): ?>

                            <!-- Mostrar la imagen de la receta. -->
                            <img src="<?= escapar($receta['imagen']) ?>"
                                 class="card-img-top"
                                 alt="<?= escapar($receta['nombre']) ?>">

                        <?php endif; ?>

                        <!-- Cuerpo de la tarjeta con los datos principales. -->
                        <div class="card-body">

                            <!-- Mostrar el nombre de la receta. -->
                            <h2 class="card-title"><?= escapar($receta['nombre']) ?></h2>

                            <!-- Mostrar la categoría de la receta. -->
                            <p class="card-text">
                                Categoría: <?= escapar($receta['categoria']) ?>
                            </p>

                            <!-- Enlace al detalle de la receta. -->
                            <a href="detalle_receta.php?id=<?= (int) $receta['id_receta'] ?>"
                               class="btn btn-primary">Ver receta -&gt;</a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

<!-- Incluir el pie de página común de la aplicación. -->
<?php include __DIR__ . '/../includes/footer.php'; ?>
