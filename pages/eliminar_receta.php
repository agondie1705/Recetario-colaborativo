
<?php

    define('ACCESO_PERMITIDO', true);
    require_once __DIR__ . '/../includes/conexion.php';

    // Recuperar y validar el ID de la receta
    $id_receta = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id_receta) {
        header('Location: receta.php');
        exit;
    }

    $error = '';
    $receta = false;

    try {

        // Recuperar la receta que se desea eliminar
        $sql = "SELECT id_receta, nombre
                FROM receta
                WHERE id_receta = :id_receta";

        $consulta = $pdo->prepare($sql);
        $consulta->execute(['id_receta' => $id_receta]);

        $receta = $consulta->fetch();

        if (!$receta) {
            header('Location: receta.php');
            exit;
        }

    } catch (PDOException $e) {

        error_log('Error al recuperar la receta para eliminar: ' . $e->getMessage());

        $error = 'No se pudo recuperar la receta.';

    }

    // Procesar la confirmación de eliminación
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {

        try {

            // Iniciar la transacción
            $pdo->beginTransaction();

            // Eliminar primero las relaciones con los ingredientes
            $sql = "DELETE FROM `receta-ingredientes`
                    WHERE id_receta = :id_receta";

            $consulta = $pdo->prepare($sql);
            $consulta->execute(['id_receta' => $id_receta]);

            // Eliminar la receta
            $sql = "DELETE FROM receta
                    WHERE id_receta = :id_receta";

            $consulta = $pdo->prepare($sql);
            $consulta->execute(['id_receta' => $id_receta]);

            // Confirmar la transacción
            $pdo->commit();

            // Redirigir al listado de recetas
            header('Location: receta.php?mensaje=eliminada');
            exit;

        } catch (PDOException $e) {

            // Deshacer los cambios si ocurre un error
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('Error al eliminar la receta: ' . $e->getMessage());

            $error = 'No se pudo eliminar la receta. Inténtalo de nuevo.';

        }

    }

    include __DIR__ . '/../includes/header.php';

?>

<main class="container mt-5">

    <h1 class="text-center mb-4">Eliminar receta</h1>

    <?php if (!empty($error)): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>

        <a href="receta.php" class="btn btn-secondary">Volver al listado</a>

    <?php elseif ($receta): ?>

        <div class="alert alert-warning">

            ¿Estás seguro de que deseas eliminar la receta
            <strong><?= htmlspecialchars($receta['nombre']) ?></strong>?

            <p class="mb-0 mt-2">Esta acción no se puede deshacer.</p>

        </div>

        <form action="eliminar_receta.php?id=<?= (int) $id_receta ?>" method="POST">

            <button type="submit" class="btn btn-danger">Confirmar eliminación</button>

            <a href="receta.php" class="btn btn-secondary">Cancelar</a>

        </form>

    <?php endif; ?>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
