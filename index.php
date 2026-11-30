
<!--Pendiente de incorporar la barra de búsqueda definida en los wireframes de la página de inicio, 
para mantener la correspondencia entre el diseño documentado y la interfaz implementada.-->
<link rel="stylesheet" href="/css/styles.css">
<?php

define('ACCESO_PERMITIDO', true);
require_once './includes/conexion.php';
require_once './includes/funciones.php';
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

    // Recuperar las tres recetas destacadas desde la base de datos
    $sql = "SELECT
                id_receta,
                nombre,
                imagen
            FROM receta
            ORDER BY id_receta ASC
            LIMIT 3";

    $consulta = $pdo->query($sql);
    $recetas = $consulta->fetchAll();

} catch (PDOException $e) {

    error_log('Error al recuperar las recetas destacadas: ' . $e->getMessage());

    $recetas = [];
    $error = 'No se pudieron cargar las recetas destacadas.';

}

?>

<?php include './includes/header.php'; ?>

<section class="hero container">

    <div class="row align-items-center g-5">

        <!-- Columna izquierda: contenido -->
        <div class="col-lg-6 hero-contenido">

            <span class="hero-etiqueta">DESCUBRE NUEVAS RECETAS</span>

            <h1>Saboria</h1>

            <p class="lead">
                Descubre, crea y comparte recetas de cocina.
                Encuentra inspiración para tus próximos platos.
            </p>

            <h2>¿Qué te apetece cocinar?</h2>

            <form method="GET" action="./pages/receta.php" class="formulario-busqueda mb-4">

                <div class="mb-3">

                    <label for="buscar" class="form-label">Buscar receta</label>

                    <input
                        type="text"
                        name="buscar"
                        id="buscar"
                        class="form-control"
                        placeholder="Ejemplo: Tortitas"
                        value="<?= escapar($busqueda) ?>"
                    >

                </div>

                <div class="mb-3">

                    <label for="categoria" class="form-label">Categoría</label>

                    <select name="categoria" id="categoria" class="form-select">

                        <option value="">Todas las categorías</option>

                        <?php foreach ($categorias as $cat): ?>

                            <option
                                value="<?= (int) $cat['id_categoria'] ?>"
                                <?= (string) $categoria === (string) $cat['id_categoria'] ? 'selected' : '' ?>
                            >
                                <?= escapar($cat['nombre_categoria']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Buscar recetas
                </button>

            </form>

            <div class="hero-botones">

                <a href="./pages/receta.php" class="btn btn-primary">
                    Ver recetas
                </a>

                <a href="./pages/crear_receta.php" class="btn btn-outline-primary">
                    Crear receta +
                </a>

            </div>

        </div>

        <!-- Columna derecha: vídeo -->
        <div class="col-lg-6">

            <div class="hero-video">

                <video autoplay muted loop playsinline controls preload="metadata">

                    <source src="./video/saboria.mp4" type="video/mp4">

                    Tu navegador no admite la reproducción de vídeo.

                </video>

            </div>

        </div>

    </div>

</section>

<section class="container mt-5">

    <h2 class="text-center mb-4">Recetas destacadas</h2>

    <?php if (!empty($error)): ?>

        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>

    <?php elseif (empty($recetas)): ?>

        <div class="alert alert-info">Todavía no hay recetas disponibles.</div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($recetas as $receta): ?>

                <div class="col-md-4">

                    <div class="card h-100">

                        <?php if (!empty($receta['imagen'])): ?>

                            <img src="<?= htmlspecialchars($receta['imagen']) ?>" class="card-img-top" alt="<?= htmlspecialchars($receta['nombre']) ?>">

                        <?php endif; ?>

                        <div class="card-body">

                            <h5 class="card-title"><?= htmlspecialchars($receta['nombre']) ?></h5>

                            <a href="./pages/detalle_receta.php?id=<?= (int) $receta['id_receta'] ?>" class="btn btn-primary">Ver detalle -></a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<?php include './includes/footer.php'; ?>
