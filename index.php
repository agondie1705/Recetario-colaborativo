
<!--Pendiente de incorporar la barra de búsqueda definida en los wireframes de la página de inicio, 
para mantener la correspondencia entre el diseño documentado y la interfaz implementada.-->

<?php

define('ACCESO_PERMITIDO', true);
require_once './includes/conexion.php';

try {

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

<section class="hero container text-center">

    <h1>Recetario Colaborativo</h1>

    <p class="lead">Descubre, crea y comparte recetas de cocina.</p>

    <a href="./pages/receta.php" class="btn btn-primary">Ver receta</a>

    <a href="./pages/crear_receta.php" class="btn btn-outline-primary">Crear receta</a>

</section>

<section class="container mt-5">

    <h2 class="text-center mb-4">Recetas destacadas</h2>

    <?php if (!empty($error)): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php elseif (empty($recetas)): ?>

        <div class="alert alert-info">
            Todavía no hay recetas disponibles.
        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($recetas as $receta): ?>

                <div class="col-md-4">

                    <div class="card h-100">

                        <?php if (!empty($receta['imagen'])): ?>

                            <img
                                src="<?= htmlspecialchars($receta['imagen']) ?>"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($receta['nombre']) ?>"
                            >

                        <?php endif; ?>

                        <div class="card-body">

                            <h5 class="card-title">
                                <?= htmlspecialchars($receta['nombre']) ?>
                            </h5>

                            <a
                                href="./pages/detalle_receta.php?id=<?= (int) $receta['id_receta'] ?>"
                                class="btn btn-primary"
                            >
                                Ver detalle
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<?php include './includes/footer.php'; ?>
