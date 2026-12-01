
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


    // Inicializar las variables que almacenarán los datos de la receta y los posibles errores.
    $error = '';
    $nombre = '';
    $id_categoria = '';
    $descripcion = '';
    $imagen = '';
    $ingredientesTexto = '';
    $preparacion = '';


    try {

        // Recuperar los datos de la receta seleccionada mediante su identificador.
        $sql = "SELECT *
                FROM receta
                WHERE id_receta = :id_receta";

        // Preparar y ejecutar la consulta utilizando el identificador de la receta.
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


        // Recuperar los ingredientes asociados a la receta y sus cantidades.
        // Se relacionan las tablas receta-ingredientes e ingredientes mediante INNER JOIN.
        $sql = "SELECT i.nombre, ri.cantidad
                FROM `receta-ingredientes` ri
                INNER JOIN ingredientes i
                    ON ri.id_ingredientes = i.id_ingredientes
                WHERE ri.id_receta = :id_receta";

        // Preparar y ejecutar la consulta de ingredientes.
        $consulta = $pdo->prepare($sql);
        $consulta->execute(['id_receta' => $id_receta]);

        // Recuperar todos los ingredientes asociados a la receta.
        $ingredientesActuales = $consulta->fetchAll();


        // Preparar los ingredientes para mostrarlos en el formulario de edición.
        // Cada ingrediente se mostrará en una línea con el formato: Nombre | cantidad.
        foreach ($ingredientesActuales as $ingrediente) {

            $ingredientesTexto .= $ingrediente['nombre'] . ' | ' . $ingrediente['cantidad'] . "\n";

        }


        // Recuperar los datos actuales de la receta y almacenarlos en variables.
        // Estas variables se utilizarán para rellenar los campos del formulario.
        $nombre = $receta['nombre'];
        $id_categoria = $receta['id_categoria'];
        $descripcion = $receta['descripcion'];
        $imagen = $receta['imagen'];
        $preparacion = $receta['preparacion'];


    } catch (PDOException $e) {

        // Registrar el error técnico en los registros del servidor.
        error_log('Error al recuperar la receta: ' . $e->getMessage());

        // Mostrar un mensaje de error al usuario.
        $error = 'No se pudo recuperar la receta.';

    }


    // Comprobar si se ha enviado el formulario mediante el método POST
    // y si no se ha producido ningún error al recuperar la receta.
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {

        // Recuperar los datos enviados desde el formulario.
        // trim elimina los espacios sobrantes al principio y al final.
        $nombre = trim($_POST['nombre'] ?? '');
        $id_categoria = filter_var($_POST['id_categoria'] ?? '', FILTER_VALIDATE_INT);
        $descripcion = trim($_POST['descripcion'] ?? '');
        $imagen = trim($_POST['imagen'] ?? '');
        $ingredientesTexto = trim($_POST['ingredientes'] ?? '');
        $preparacion = trim($_POST['preparacion'] ?? '');


        try {

            // Comprobar que todos los campos obligatorios contienen información.
            if (
                $nombre === '' ||
                !$id_categoria ||
                $descripcion === '' ||
                $imagen === '' ||
                $ingredientesTexto === '' ||
                $preparacion === ''
            ) {
                throw new Exception('Todos los campos son obligatorios.');
            }


            // Comprobar que el nombre y la URL de la imagen no superan sus longitudes máximas.
            if (mb_strlen($nombre) > 100 || mb_strlen($imagen) > 255) {
                throw new Exception('El nombre o la imagen superan la longitud permitida.');
            }


            // Validar que la dirección de la imagen tenga un formato de URL válido.
            if (!filter_var($imagen, FILTER_VALIDATE_URL)) {
                throw new Exception('La URL de la imagen no es válida.');
            }


            // Comprobar que la categoría seleccionada existe en la base de datos.
            $sql = "SELECT id_categoria
                    FROM categoria
                    WHERE id_categoria = :id_categoria";

            // Preparar y ejecutar la consulta de comprobación.
            $consulta = $pdo->prepare($sql);
            $consulta->execute(['id_categoria' => $id_categoria]);

            // Si la categoría no existe, mostrar un error.
            if (!$consulta->fetch()) {
                throw new Exception('La categoría seleccionada no existe.');
            }


            // Dividir el texto de ingredientes en líneas individuales.
            // Se admiten los saltos de línea de distintos sistemas operativos.
            $lineas = preg_split('/\r\n|\r|\n/', $ingredientesTexto);

            // Inicializar el array que almacenará los ingredientes validados.
            $ingredientes = [];


            // Recorrer cada línea del formulario para procesar los ingredientes.
            foreach ($lineas as $linea) {

                // Separar el nombre y la cantidad utilizando el carácter |.
                $partes = explode('|', $linea);

                // Comprobar que cada línea contiene exactamente dos partes.
                if (count($partes) !== 2) {
                    throw new Exception('Revisa el formato de los ingredientes. Utiliza: Nombre | cantidad.');
                }

                // Limpiar los espacios sobrantes del nombre y de la cantidad.
                $nombreIngrediente = trim($partes[0]);
                $cantidad = trim($partes[1]);

                // Comprobar que el ingrediente tiene nombre y cantidad.
                if ($nombreIngrediente === '' || $cantidad === '') {
                    throw new Exception('Cada ingrediente debe tener un nombre y una cantidad.');
                }

                // Comprobar que el nombre y la cantidad no superan sus longitudes máximas.
                if (mb_strlen($nombreIngrediente) > 100 || mb_strlen($cantidad) > 50) {
                    throw new Exception('El nombre de un ingrediente o su cantidad superan la longitud permitida.');
                }

                // Guardar el ingrediente validado dentro del array.
                $ingredientes[] = [
                    'nombre' => $nombreIngrediente,
                    'cantidad' => $cantidad
                ];

            }


            // Iniciar una transacción para agrupar todas las modificaciones.
            // Así se pueden deshacer los cambios si ocurre algún error.
            $pdo->beginTransaction();


            // Actualizar los datos principales de la receta en la base de datos.
            $sql = "UPDATE receta
                    SET nombre = :nombre,
                        descripcion = :descripcion,
                        imagen = :imagen,
                        preparacion = :preparacion,
                        id_categoria = :id_categoria
                    WHERE id_receta = :id_receta";

            // Preparar y ejecutar la consulta con los nuevos datos.
            $consulta = $pdo->prepare($sql);
            $consulta->execute([
                'nombre' => $nombre,
                'descripcion' => $descripcion,
                'imagen' => $imagen,
                'preparacion' => $preparacion,
                'id_categoria' => $id_categoria,
                'id_receta' => $id_receta
            ]);


            // Eliminar las relaciones anteriores entre la receta y sus ingredientes.
            // Los ingredientes de la tabla ingredientes no se eliminan.
            $sql = "DELETE FROM `receta-ingredientes`
                    WHERE id_receta = :id_receta";

            // Ejecutar la eliminación de las relaciones anteriores.
            $consulta = $pdo->prepare($sql);
            $consulta->execute(['id_receta' => $id_receta]);


            // Preparar una consulta para buscar si un ingrediente ya existe.
            $sqlBuscar = "SELECT id_ingredientes
                          FROM ingredientes
                          WHERE nombre = :nombre";

            $consultaBuscar = $pdo->prepare($sqlBuscar);


            // Preparar una consulta para insertar un ingrediente nuevo.
            $sqlInsertar = "INSERT INTO ingredientes (nombre)
                            VALUES (:nombre)";

            $consultaInsertar = $pdo->prepare($sqlInsertar);


            // Preparar una consulta para relacionar un ingrediente con la receta.
            $sqlRelacion = "INSERT INTO `receta-ingredientes`
                                (id_receta, id_ingredientes, cantidad)
                            VALUES
                                (:id_receta, :id_ingredientes, :cantidad)";

            $consultaRelacion = $pdo->prepare($sqlRelacion);


            // Recorrer los ingredientes introducidos en el formulario.
            foreach ($ingredientes as $ingrediente) {

                // Buscar si el ingrediente ya está registrado en la base de datos.
                $consultaBuscar->execute([
                    'nombre' => $ingrediente['nombre']
                ]);

                // Recuperar el resultado de la búsqueda.
                $resultado = $consultaBuscar->fetch();


                // Comprobar si el ingrediente ya existe.
                if ($resultado) {

                    // Si existe, reutilizar su identificador.
                    $id_ingredientes = $resultado['id_ingredientes'];

                } else {

                    // Si no existe, insertarlo en la tabla de ingredientes.
                    $consultaInsertar->execute([
                        'nombre' => $ingrediente['nombre']
                    ]);

                    // Recuperar el identificador del ingrediente recién insertado.
                    $id_ingredientes = $pdo->lastInsertId();

                }


                // Crear la relación entre la receta y el ingrediente,
                // almacenando también la cantidad correspondiente.
                $consultaRelacion->execute([
                    'id_receta' => $id_receta,
                    'id_ingredientes' => $id_ingredientes,
                    'cantidad' => $ingrediente['cantidad']
                ]);

            }


            // Confirmar la transacción y guardar definitivamente todos los cambios.
            $pdo->commit();


            // Redirigir al detalle de la receta una vez actualizada correctamente.
            header('Location: detalle_receta.php?id=' . $id_receta . '&mensaje=actualizada');
            exit;


        } catch (PDOException $e) {

            // Si existe una transacción activa, deshacer todos los cambios realizados.
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            // Registrar el error técnico en los registros del servidor.
            error_log('Error al actualizar la receta: ' . $e->getMessage());

            // Mostrar un mensaje genérico al usuario.
            $error = 'No se pudo actualizar la receta. Inténtalo de nuevo.';


        } catch (Exception $e) {

            // Si existe una transacción activa, deshacer los cambios realizados.
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            // Guardar el mensaje de validación que ha provocado el error.
            $error = $e->getMessage();

        }

    }


    // Recuperar las categorías disponibles para mostrarlas en el selector del formulario.
    try {

        // Consultar los identificadores y nombres de todas las categorías.
        $sql = "SELECT id_categoria, nombre_categoria
                FROM categoria
                ORDER BY nombre_categoria ASC";

        // Ejecutar la consulta y recuperar todas las categorías.
        $consulta = $pdo->query($sql);
        $categorias = $consulta->fetchAll();


    } catch (PDOException $e) {

        // Registrar el error técnico al recuperar las categorías.
        error_log('Error al recuperar las categorías: ' . $e->getMessage());

        // Inicializar el array vacío si no se pueden recuperar las categorías.
        $categorias = [];

        // Mostrar un mensaje de error al usuario.
        $error = 'No se pudieron cargar las categorías.';

    }


    // Incluir la cabecera común de la aplicación.
    include __DIR__ . '/../includes/header.php';

?>


<!-- Contenedor principal de la página de edición. -->
<main class="container mt-5">

    <!-- Título de la página. -->
    <h1 class="text-center mb-4">Editar receta</h1>


    <!-- Mostrar el mensaje de error si se ha producido alguno. -->
    <?php if (!empty($error)): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>


    <!-- Comprobar que se han podido recuperar las categorías antes de mostrar el formulario. -->
    <?php if (!empty($categorias)): ?>


        <!-- Formulario para editar la receta.
             El identificador se envía mediante GET y los datos mediante POST. -->
        <form action="editar_receta.php?id=<?= (int) $id_receta ?>" method="POST">


            <!-- Campo para modificar el nombre de la receta. -->
            <div class="mb-3">

                <label for="nombre" class="form-label">Nombre de la receta</label>

                <!-- Mostrar el nombre actual de la receta. -->
                <input type="text" name="nombre" id="nombre" class="form-control" maxlength="100" value="<?= htmlspecialchars($nombre) ?>" required>

            </div>


            <!-- Campo para seleccionar la categoría de la receta. -->
            <div class="mb-3">

                <label for="id_categoria" class="form-label">Categoría</label>

                <select name="id_categoria" id="id_categoria" class="form-select" required>

                    <!-- Opción inicial del selector. -->
                    <option value="">Selecciona una categoría</option>

                    <!-- Recorrer las categorías disponibles. -->
                    <?php foreach ($categorias as $categoria): ?>

                        <!-- Mostrar cada categoría y mantener seleccionada la actual. -->
                        <option value="<?= (int) $categoria['id_categoria'] ?>" <?= (string) $id_categoria === (string) $categoria['id_categoria'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($categoria['nombre_categoria']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- Campo para modificar la descripción de la receta. -->
            <div class="mb-3">

                <label for="descripcion" class="form-label">Descripción</label>

                <!-- Mostrar la descripción actual dentro del área de texto. -->
                <textarea name="descripcion" id="descripcion" class="form-control" rows="3" required><?= htmlspecialchars($descripcion) ?></textarea>

            </div>


            <!-- Campo para modificar la URL de la imagen de la receta. -->
            <div class="mb-3">

                <label for="imagen" class="form-label">URL de la imagen</label>

                <!-- Mostrar la URL de la imagen actual. -->
                <input type="url" name="imagen" id="imagen" class="form-control" maxlength="255" value="<?= htmlspecialchars($imagen) ?>" required>

            </div>


            <!-- Campo para modificar los ingredientes y sus cantidades. -->
            <div class="mb-3">

                <label for="ingredientes" class="form-label">Ingredientes y cantidades</label>

                <!-- Mostrar los ingredientes actuales, uno por línea. -->
                <textarea name="ingredientes" id="ingredientes" class="form-control" rows="5" required><?= htmlspecialchars($ingredientesTexto) ?></textarea>

                <!-- Explicar el formato que debe utilizarse para introducir los ingredientes. -->
                <small class="form-text text-muted">Introduce un ingrediente por línea, separando el nombre y la cantidad con |.</small>

            </div>


            <!-- Campo para modificar los pasos de preparación. -->
            <div class="mb-3">

                <label for="preparacion" class="form-label">Preparación</label>

                <!-- Mostrar la preparación actual de la receta. -->
                <textarea name="preparacion" id="preparacion" class="form-control" rows="6" required><?= htmlspecialchars($preparacion) ?></textarea>

            </div>


            <!-- Botón para enviar el formulario y guardar los cambios. -->
            <button type="submit" class="btn btn-primary">Guardar cambios</button>

            <!-- Enlace para cancelar la edición y volver al detalle de la receta. -->
            <a href="detalle_receta.php?id=<?= (int) $id_receta ?>" class="btn btn-secondary">Cancelar</a>


        </form>

    <?php endif; ?>

</main>


<!-- Incluir el pie de página común de la aplicación. -->
<?php include __DIR__ . '/../includes/footer.php'; ?>
