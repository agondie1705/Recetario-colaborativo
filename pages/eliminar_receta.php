
<?php

    // Definir una constante para permitir el acceso a los archivos protegidos.
    define('ACCESO_PERMITIDO', true);

    // Incluir la conexión con la base de datos.
    require_once __DIR__ . '/../includes/conexion.php';


    // Recuperar y validar el identificador de la receta recibido mediante GET.
    $id_receta = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    // Comprobar que se ha recibido un identificador válido.
    // Si no es válido, redirigir al listado de recetas.
    if (!$id_receta) {
        header('Location: receta.php');
        exit;
    }


    // Inicializar la variable que almacenará los posibles errores.
    $error = '';

    // Inicializar la variable que almacenará los datos de la receta.
    $receta = false;


    try {

        // Recuperar el identificador y el nombre de la receta que se desea eliminar.
        $sql = "SELECT id_receta, nombre
                FROM receta
                WHERE id_receta = :id_receta";

        // Preparar y ejecutar la consulta utilizando el identificador recibido.
        $consulta = $pdo->prepare($sql);
        $consulta->execute(['id_receta' => $id_receta]);

        // Obtener los datos de la receta.
        $receta = $consulta->fetch();


        // Comprobar si la receta existe en la base de datos.
        // Si no existe, volver al listado de recetas.
        if (!$receta) {
            header('Location: receta.php');
            exit;
        }


    } catch (PDOException $e) {

        // Registrar el error técnico en los registros del servidor.
        error_log('Error al recuperar la receta para eliminar: ' . $e->getMessage());

        // Mostrar un mensaje de error al usuario.
        $error = 'No se pudo recuperar la receta.';

    }


    // Comprobar si el usuario ha confirmado la eliminación mediante el formulario POST
    // y si no se ha producido ningún error al recuperar la receta.
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {

        try {

            // Iniciar una transacción para agrupar las operaciones de eliminación.
            // Si alguna operación falla, se podrán deshacer los cambios.
            $pdo->beginTransaction();


            // Eliminar primero las relaciones entre la receta y sus ingredientes.
            // Esto evita dejar relaciones asociadas a una receta que ya no existe.
            $sql = "DELETE FROM `receta-ingredientes`
                    WHERE id_receta = :id_receta";

            // Preparar y ejecutar la consulta de eliminación de relaciones.
            $consulta = $pdo->prepare($sql);
            $consulta->execute(['id_receta' => $id_receta]);


            // Eliminar la receta de la tabla principal.
            $sql = "DELETE FROM receta
                    WHERE id_receta = :id_receta";

            // Preparar y ejecutar la consulta de eliminación de la receta.
            $consulta = $pdo->prepare($sql);
            $consulta->execute(['id_receta' => $id_receta]);


            // Confirmar la transacción y guardar definitivamente los cambios.
            $pdo->commit();


            // Redirigir al listado de recetas indicando que se ha eliminado correctamente.
            header('Location: receta.php?mensaje=eliminada');
            exit;


        } catch (PDOException $e) {

            // Si existe una transacción activa, deshacer los cambios realizados.
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            // Registrar el error técnico en los registros del servidor.
            error_log('Error al eliminar la receta: ' . $e->getMessage());

            // Mostrar un mensaje de error al usuario.
            $error = 'No se pudo eliminar la receta. Inténtalo de nuevo.';

        }

    }


    // Incluir la cabecera común de la aplicación.
    include __DIR__ . '/../includes/header.php';

?>


<!-- Contenedor principal de la página de eliminación. -->
<main class="container mt-5">

    <!-- Título de la página. -->
    <h1 class="text-center mb-4">Eliminar receta</h1>


    <!-- Mostrar el mensaje de error si se ha producido alguno. -->
    <?php if (!empty($error)): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>

        <!-- Enlace para volver al listado de recetas. -->
        <a href="receta.php" class="btn btn-secondary">Volver al listado</a>


    <!-- Mostrar la confirmación si la receta existe y no hay errores. -->
    <?php elseif ($receta): ?>

        <div class="alert alert-warning">

            <!-- Mostrar el nombre de la receta que se va a eliminar.
                 htmlspecialchars evita interpretar contenido como código HTML. -->
            ¿Estás seguro de que deseas eliminar la receta
            <strong><?= htmlspecialchars($receta['nombre']) ?></strong>?

            <!-- Avisar al usuario de que la eliminación no se puede deshacer. -->
            <p class="mb-0 mt-2">Esta acción no se puede deshacer.</p>

        </div>


        <!-- Formulario para confirmar la eliminación.
             Se utiliza POST para ejecutar la operación de borrado. -->
        <form action="eliminar_receta.php?id=<?= (int) $id_receta ?>" method="POST">

            <!-- Botón que confirma y ejecuta la eliminación de la receta. -->
            <button type="submit" class="btn btn-danger">Confirmar eliminación</button>

            <!-- Enlace para cancelar la operación y volver al listado. -->
            <a href="receta.php" class="btn btn-secondary">Cancelar</a>

        </form>

    <?php endif; ?>

</main>


<!-- Incluir el pie de página común de la aplicación. -->
<?php include __DIR__ . '/../includes/footer.php'; ?>
