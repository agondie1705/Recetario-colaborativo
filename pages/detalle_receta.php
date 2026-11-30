<link rel="stylesheet" href="../css/styles.css">
<?php

    define('ACCESO_PERMITIDO', true);
    require_once __DIR__ . '/../includes/conexion.php';

    // Comprobar que se ha recibido un identificador válido
    $id_receta = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id_receta || $id_receta <= 0) {
        header('Location: receta.php');
        exit;
    }

    try {

        // Recuperar los datos principales de la receta
        $sql = "SELECT
                    r.id_receta,
                    r.nombre,
                    r.descripcion,
                    r.imagen,
                    r.preparacion,
                    c.nombre_categoria AS categoria
                FROM receta r
                INNER JOIN categoria c
                    ON r.id_categoria = c.id_categoria
                WHERE r.id_receta = :id";

        $consulta = $pdo->prepare($sql);
        $consulta->execute(['id' => $id_receta]);

        $receta = $consulta->fetch();

        // Comprobar que la receta existe
        if (!$receta) {
            header('Location: receta.php');
            exit;
        }

        // Recuperar los ingredientes y sus cantidades
        $sql_ingredientes = "SELECT
                                i.nombre,
                                ri.cantidad
                            FROM `receta-ingredientes` ri
                            INNER JOIN ingredientes i
                                ON ri.id_ingredientes = i.id_ingredientes
                            WHERE ri.id_receta = :id";

        $consulta_ingredientes = $pdo->prepare($sql_ingredientes);
        $consulta_ingredientes->execute(['id' => $id_receta]);

        $ingredientes = $consulta_ingredientes->fetchAll();

    } catch (PDOException $e) {

        error_log('Error al recuperar el detalle de la receta: ' . $e->getMessage());

        die('No se pudo cargar la receta.');

    }

    include __DIR__ . '/../includes/header.php';

?>
<!-- agreggamos css para que la imagen de la receta se vea mas grande y centrada y que el texto de la receta se vea mas grande y centrado-->


<main class="container mt-5">
    <!-- Botón para volver al listado -->
    <a href="receta.php" class="btn btn-outline-secondary mb-4">Volver a las recetas</a>
    <article> 
        <section class="contenedor-grid mb-4">
            <div class="imagen-receta">
                <?php if (!empty($receta['imagen'])): ?>
                    <img src="<?= htmlspecialchars($receta['imagen']) ?>" alt="<?= htmlspecialchars($receta['nombre']) ?>" class="img-fluid rounded">
                <?php else: ?>
                    <p>No hay imagen disponible para esta receta.</p>
                <?php endif; ?>
            </div>
            <div class ="informacion-receta">
                <h1 class="mb-3"><?= htmlspecialchars($receta['nombre']) ?></h1>
                <p class="text-muted">Categoría: <?= htmlspecialchars($receta['categoria']) ?></p>
                <section class="mb-4">
                    <h2>Descripción</h2>
                    <p><?= nl2br(htmlspecialchars($receta['descripcion'])) ?></p>
                </section>
                <!--botones Editar receta y Eliminar receta -->
                <div class="mb-4">
                    <a href="editar_receta.php?id=<?= $receta['id_receta'] ?>" class="btn btn-primary me-2">Editar receta</a>
                    <a href="eliminar_receta.php?id=<?= $receta['id_receta'] ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar esta receta?');">Eliminar receta</a>
                </div>

            </div>
            <div class="ingredientes-receta">
                <section class="mb-4">
                    <h2>Ingredientes</h2>
                    <?php if (!empty($ingredientes)): ?>
                        <ul>
                            <?php foreach ($ingredientes as $ingrediente): ?>
                                <li>
                                    <?= htmlspecialchars($ingrediente['nombre']) ?>:
                                    <?= htmlspecialchars($ingrediente['cantidad']) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>Esta receta todavía no tiene ingredientes registrados.</p>
                    <?php endif; ?>
                </section>
            </div>
            <div class="preparacion-receta">
                <section class="mb-4">
                    <h2>Preparación</h2>
                    <?php
                        // Dividir la preparación en pasos
                        $pasos = explode('.', $receta['preparacion']);

                        // Limpiar y eliminar la numeración original
                        $pasos = array_map(function ($paso) {
                            $paso = trim($paso);
                            return preg_replace('/^\d+\.?\s*/', '', $paso);
                        }, $pasos);

                        // Eliminar pasos vacíos
                        $pasos = array_filter($pasos);
                    ?>
                    <ol>
                        <?php foreach ($pasos as $paso): ?>
                            <li class="mb-2">
                                <?= htmlspecialchars($paso) ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </section>
            </div>
        </section>
    </article>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
