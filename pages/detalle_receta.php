
<?php

    // Definir una constante para permitir el acceso a los archivos protegidos.
    define('ACCESO_PERMITIDO', true);

    // Incluir la conexión con la base de datos.
    require_once __DIR__ . '/../includes/conexion.php';


    // Recoger y validar el identificador de la receta recibido mediante GET.
    $id_receta = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    // Comprobar que el identificador existe y es un número positivo.
    // Si no es válido, redirigir al listado de recetas.
    if (!$id_receta || $id_receta <= 0) {
        header('Location: receta.php');
        exit;
    }


    try {

        // Consultar los datos principales de la receta y el nombre de su categoría.
        // Se utiliza INNER JOIN para relacionar las tablas receta y categoria.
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

        // Preparar la consulta y ejecutar la búsqueda utilizando el identificador recibido.
        $consulta = $pdo->prepare($sql);
        $consulta->execute(['id' => $id_receta]);

        // Recuperar los datos de la receta encontrada.
        $receta = $consulta->fetch();


        // Comprobar si la receta existe en la base de datos.
        // Si no se encuentra, volver al listado de recetas.
        if (!$receta) {
            header('Location: receta.php');
            exit;
        }


        // Consultar los ingredientes asociados a la receta y sus cantidades.
        // Se relacionan las tablas receta-ingredientes e ingredientes mediante INNER JOIN.
        $sql_ingredientes = "SELECT
                                i.nombre,
                                ri.cantidad
                            FROM `receta-ingredientes` ri
                            INNER JOIN ingredientes i
                                ON ri.id_ingredientes = i.id_ingredientes
                            WHERE ri.id_receta = :id";

        // Preparar y ejecutar la consulta de ingredientes.
        $consulta_ingredientes = $pdo->prepare($sql_ingredientes);
        $consulta_ingredientes->execute(['id' => $id_receta]);

        // Recuperar todos los ingredientes de la receta.
        $ingredientes = $consulta_ingredientes->fetchAll();


    } catch (PDOException $e) {

        // Registrar el error técnico en los registros del servidor.
        error_log('Error al recuperar el detalle de la receta: ' . $e->getMessage());

        // Mostrar un mensaje si no se puede cargar la información.
        die('No se pudo cargar la receta.');

    }


    // Incluir la cabecera común de la aplicación.
    include __DIR__ . '/../includes/header.php';

?>

<!-- Estilos aplicados para mostrar la imagen y la información de la receta
     de forma más grande, centrada y organizada. -->


<!-- Contenedor principal de la página de detalle. -->
<main class="container mt-5">

    <!-- Enlace para regresar al listado de recetas. -->
    <a href="receta.php" class="btn btn-outline-secondary mb-4">Volver a las recetas</a>

    <!-- Artículo que contiene toda la información de la receta. -->
    <article>

        <!-- Distribuir la información en una cuadrícula de dos columnas. -->
        <section class="contenedor-grid mb-4">

            <!-- Bloque que muestra la imagen de la receta. -->
            <div class="imagen-receta">

                <!-- Comprobar si la receta tiene una imagen asociada. -->
                <?php if (!empty($receta['imagen'])): ?>

                    <!-- Mostrar la imagen con un texto alternativo descriptivo. -->
                    <img src="<?= htmlspecialchars($receta['imagen']) ?>" alt="<?= htmlspecialchars($receta['nombre']) ?>" class="img-fluid rounded">

                <?php else: ?>

                    <!-- Mostrar un mensaje cuando no hay imagen disponible. -->
                    <p>No hay imagen disponible para esta receta.</p>

                <?php endif; ?>

            </div>


            <!-- Bloque que muestra los datos generales de la receta. -->
            <div class ="informacion-receta">

                <!-- Mostrar el nombre de la receta como título principal. -->
                <h1 class="mb-3"><?= htmlspecialchars($receta['nombre']) ?></h1>

                <!-- Mostrar la categoría a la que pertenece la receta. -->
                <p class="text-muted">Categoría: <?= htmlspecialchars($receta['categoria']) ?></p>

                <!-- Mostrar la descripción de la receta. -->
                <section class="mb-4">

                    <h2>Descripción</h2>

                    <!-- nl2br conserva los saltos de línea y htmlspecialchars protege el contenido. -->
                    <p><?= nl2br(htmlspecialchars($receta['descripcion'])) ?></p>

                </section>


                <!-- Botones para editar o eliminar la receta actual. -->
                <div class="mb-4">

                    <!-- Enlace a la página de edición, enviando el identificador de la receta. -->
                    <a href="editar_receta.php?id=<?= $receta['id_receta'] ?>" class="btn btn-primary me-2">Editar receta</a>

                    <!-- Enlace para eliminar la receta con una confirmación previa del usuario. -->
                    <a href="eliminar_receta.php?id=<?= $receta['id_receta'] ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar esta receta?');">Eliminar receta</a>

                </div>

            </div>


            <!-- Bloque que muestra los ingredientes y sus cantidades. -->
            <div class="ingredientes-receta">

                <section class="mb-4">

                    <h2>Ingredientes</h2>

                    <!-- Comprobar si la receta tiene ingredientes registrados. -->
                    <?php if (!empty($ingredientes)): ?>

                        <!-- Mostrar los ingredientes mediante una lista. -->
                        <ul>

                            <!-- Recorrer todos los ingredientes recuperados de la base de datos. -->
                            <?php foreach ($ingredientes as $ingrediente): ?>

                                <li>

                                    <!-- Mostrar el nombre del ingrediente y su cantidad. -->
                                    <?= htmlspecialchars($ingrediente['nombre']) ?>:
                                    <?= htmlspecialchars($ingrediente['cantidad']) ?>

                                </li>

                            <?php endforeach; ?>

                        </ul>

                    <?php else: ?>

                        <!-- Mostrar un aviso si todavía no hay ingredientes asociados. -->
                        <p>Esta receta todavía no tiene ingredientes registrados.</p>

                    <?php endif; ?>

                </section>

            </div>


            <!-- Bloque que muestra los pasos necesarios para preparar la receta. -->
            <div class="preparacion-receta">

                <section class="mb-4">

                    <h2>Preparación</h2>

                    <?php

                        // Dividir el texto de preparación en pasos utilizando el punto como separador.
                        $pasos = explode('.', $receta['preparacion']);

                        // Recorrer los pasos para eliminar espacios sobrantes y su numeración original.
                        $pasos = array_map(function ($paso) {

                            // Eliminar espacios al principio y al final del paso.
                            $paso = trim($paso);

                            // Eliminar la numeración inicial, por ejemplo, "1." o "2.".
                            return preg_replace('/^\d+\.?\s*/', '', $paso);

                        }, $pasos);

                        // Eliminar los pasos vacíos que puedan haberse generado al dividir el texto.
                        $pasos = array_filter($pasos);

                    ?>

                    <!-- Mostrar los pasos en una lista ordenada automáticamente. -->
                    <ol>

                        <!-- Recorrer cada paso de la preparación. -->
                        <?php foreach ($pasos as $paso): ?>

                            <li class="mb-2">

                                <!-- Mostrar el contenido del paso de forma segura. -->
                                <?= htmlspecialchars($paso) ?>

                            </li>

                        <?php endforeach; ?>

                    </ol>

                </section>

            </div>

        </section>

    </article>

</main>


<!-- Incluir el pie de página común de la aplicación. -->
<?php include __DIR__ . '/../includes/footer.php'; ?>
