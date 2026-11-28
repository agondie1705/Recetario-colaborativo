
<?php

    define('ACCESO_PERMITIDO', true);
    require_once __DIR__ . '/../includes/conexion.php';

    try {

        // Recuperar recetas y sus categorías
        $sql = "SELECT
                    r.id_receta,
                    r.nombre,
                    r.imagen,
                    c.nombre_categoria AS categoria
                FROM receta r
                INNER JOIN categoria c
                    ON r.id_categoria = c.id_categoria
                ORDER BY r.id_receta ASC";

        $consulta = $pdo->query($sql);
        $recetas = $consulta->fetchAll();

    } catch (PDOException $e) {

        error_log('Error al recuperar las recetas: ' . $e->getMessage());

        $error = 'No se pudieron cargar las recetas.';

    }

    include __DIR__ . '/../includes/header.php';

?>

<main class="container mt-5">

    <h1 class="text-center mb-4">Nuestras recetas</h1>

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

                            <h2 class="card-title"><?= htmlspecialchars($receta['nombre']) ?></h2>
                            <p class="card-text">Categoría: <?= htmlspecialchars($receta['categoria']) ?></p>

                            <a href="detalle_receta.php?id=<?= (int) $receta['id_receta'] ?>" class="btn btn-primary">Ver receta</a>
                        
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
