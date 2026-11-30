
<?php

    define('ACCESO_PERMITIDO', true);
    require_once __DIR__ . '/../includes/conexion.php';
    require_once __DIR__ . '/../includes/funciones.php';

    // Ruta base del proyecto para utilizarla desde cualquier página.
// Detectar automáticamente la ruta base del proyecto.
    $ruta_proyecto = str_replace('\\', '/', realpath(dirname(__DIR__)));
    $document_root = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));

    $ruta_base = substr($ruta_proyecto, strlen($document_root));
    $ruta_base = '/' . trim($ruta_base, '/');

    if ($ruta_base === '/') {
        $ruta_base = '';
    }
    try {
        //recoge el texto del buscador y la categoría seleccionada, si no hay nada en el buscador, se asigna una cadena vacía
        $busqueda = trim($_GET['buscar'] ?? '');

        $categoria = $_GET['categoria'] ?? '';
        //ctype_digit() verifica si la cadena contiene solo dígitos
        if ($categoria !== '' && !ctype_digit($categoria)) {
            // Si la categoría no es un número válido, se asigna una cadena vacía
            $categoria = '';
        }
        $categorias = obtenerCategorias($pdo);

        $recetas = obtenerRecetas($pdo, $busqueda, $categoria);

    } catch (PDOException $e) {

        error_log('Error al recuperar las recetas: ' . $e->getMessage());

        $error = 'No se pudieron cargar las recetas.';

    }

    include __DIR__ . '/../includes/header.php';

?>

<main class="container mt-5">
<!-- ponemos una barra de busqueda en recetas y hacemos que sea responsive con bootstrap -->
    <div class="d-flex justify-content-center align-items-center gap-3 mb-4">
        <h1 class="mb-0">Nuestras recetas</h1>

        <img src="<?= $ruta_base ?>/img/gif/giftsarten.gif" alt="Sartén cocinando" class="sarten-animada">
    </div>

        <form method="GET" action="receta.php" class="mb-4">

        <div class="row g-3">

            <div class="col-md-6">

                <label for="buscar" class="form-label">Buscar receta </label>
                <input type="text" name="buscar" id="buscar" class="form-control" placeholder="Ejemplo: Tortitas" value="<?= escapar($busqueda) ?>"> <!-- escapamos el valor del buscador para evitar inyecciones de código -->

            </div>

            <div class="col-md-4">

                <label for="categoria" class="form-label">Categoría</label>
                <select name="categoria" id="categoria" class="form-select">
                    <option value="">Todas las categorías</option>

                    <?php foreach ($categorias as $cat): ?>

                        <!-- agregamos un select con las categorias y hacemos que se seleccione la categoria que se ha seleccionado en el buscador -->
                        <option
                            value="<?= (int) $cat['id_categoria'] ?>"
                            <?= (string) $categoria === (string) $cat['id_categoria'] ? 'selected' : '' ?>>
                            <?= escapar($cat['nombre_categoria']) ?>
                        </option>

                    <?php endforeach; ?>
                </select>

            </div>

            <div class="col-md-2 d-flex align-items-end">

                <button type="submit" class="btn btn-primary w-100">
                    Buscar
                </button>

            </div>

        </div>

    </form>
    <?php if (isset($_GET['mensaje'])): ?>

        <?php if ($_GET['mensaje'] === 'creada'): ?>

            <div class="alert alert-success">
                La receta se ha creado correctamente.
            </div>

        <?php elseif ($_GET['mensaje'] === 'eliminada'): ?>

            <div class="alert alert-success">
                La receta se ha eliminado correctamente.
            </div>

        <?php endif; ?>

    <?php endif; ?>

    <?php if (!empty($error)): ?>

        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>

    <?php elseif (empty($recetas)): ?>

        <div class="alert alert-info">
            No se han encontrado recetas con esos filtros.
        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($recetas as $receta): ?>

                <div class="col-md-4">

                    <div class="card h-100">

                        <?php if (!empty($receta['imagen'])): ?>
                            <img src="<?= htmlspecialchars($receta['imagen']) ?>" class="card-img-top" alt="<?= htmlspecialchars($receta['nombre']) ?>">
                        
                        <?php endif; ?>

                        <div class="card-body">

                            <h2 class="card-title"><?= htmlspecialchars($receta['nombre']) ?></h2>
                            <p class="card-text">Categoría: <?= htmlspecialchars($receta['categoria']) ?></p>

                            <a href="detalle_receta.php?id=<?= (int) $receta['id_receta'] ?>" class="btn btn-primary">Ver receta -></a>
                        
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>