
<?php

// Definir una constante para permitir el acceso a los archivos protegidos.
define('ACCESO_PERMITIDO', true);

// Incluir la conexión con la base de datos.
// __DIR__ obtiene la ruta absoluta de la carpeta actual.
require_once __DIR__ . '/../includes/conexion.php';

// Inicializar las variables que almacenarán los datos del formulario.
$error = '';
$nombre = '';
$id_categoria = '';
$descripcion = '';
$imagen = '';
$ingredientesTexto = '';
$preparacion = '';


// Comprobar si el formulario se ha enviado mediante el método POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recuperar los datos enviados y eliminar los espacios sobrantes al principio y al final.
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
            // Si falta algún dato, lanzar una excepción.
            throw new Exception('Todos los campos son obligatorios.');
        }

        // Comprobar que el nombre y la URL de la imagen no superan sus longitudes máximas.
        if (mb_strlen($nombre) > 100 || mb_strlen($imagen) > 255) {
            throw new Exception('El nombre o la imagen superan la longitud permitida.');
        }

        // Comprobar que el valor introducido en el campo de imagen es una URL válida.
        if (!filter_var($imagen, FILTER_VALIDATE_URL)) {
            throw new Exception('La URL de la imagen no es válida.');
        }

        // Consultar si la categoría seleccionada existe en la base de datos.
        $sql = "SELECT id_categoria
                FROM categoria
                WHERE id_categoria = :id_categoria";

        // Preparar y ejecutar la consulta utilizando un parámetro.
        $consulta = $pdo->prepare($sql);
        $consulta->execute(['id_categoria' => $id_categoria]);

        // Si no se encuentra la categoría, detener el proceso.
        if (!$consulta->fetch()) {
            throw new Exception('La categoría seleccionada no existe.');
        }

        // Dividir el texto de los ingredientes en líneas individuales.
        $lineas = preg_split('/\r\n|\r|\n/', $ingredientesTexto);

        // Crear un array vacío para almacenar los ingredientes y sus cantidades.
        $ingredientes = [];

        // Recorrer cada línea introducida en el formulario.
        foreach ($lineas as $linea) {

            // Separar el nombre del ingrediente y su cantidad mediante el carácter |.
            $partes = explode('|', $linea);

            // Comprobar que cada línea contiene exactamente dos partes.
            if (count($partes) !== 2) {
                throw new Exception('Revisa el formato de los ingredientes. Utiliza: Nombre | cantidad.');
            }

            // Obtener el nombre del ingrediente y su cantidad eliminando espacios sobrantes.
            $nombreIngrediente = trim($partes[0]);
            $cantidad = trim($partes[1]);

            // Comprobar que ambas partes contienen información.
            if ($nombreIngrediente === '' || $cantidad === '') {
                throw new Exception('Cada ingrediente debe tener un nombre y una cantidad.');
            }

            // Comprobar que el nombre y la cantidad respetan las longitudes máximas.
            if (mb_strlen($nombreIngrediente) > 100 || mb_strlen($cantidad) > 50) {
                throw new Exception('El nombre de un ingrediente o su cantidad superan la longitud permitida.');
            }

            // Guardar el ingrediente y su cantidad en el array.
            $ingredientes[] = [
                'nombre' => $nombreIngrediente,
                'cantidad' => $cantidad
            ];

        }


        // Iniciar una transacción para que todas las operaciones se realicen correctamente.
        $pdo->beginTransaction();

        // Preparar la consulta para insertar la nueva receta en la tabla receta.
        $sql = "INSERT INTO receta
                    (nombre, descripcion, imagen, preparacion, id_categoria)
                VALUES
                    (:nombre, :descripcion, :imagen, :preparacion, :id_categoria)";

        // Preparar y ejecutar la inserción con los datos del formulario.
        $consulta = $pdo->prepare($sql);
        $consulta->execute([
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'imagen' => $imagen,
            'preparacion' => $preparacion,
            'id_categoria' => $id_categoria
        ]);

        // Recuperar el identificador de la receta recién creada.
        $id_receta = $pdo->lastInsertId();


        // Preparar una consulta para comprobar si cada ingrediente ya existe.
        $sqlBuscar = "SELECT id_ingredientes
                      FROM ingredientes
                      WHERE nombre = :nombre";

        $consultaBuscar = $pdo->prepare($sqlBuscar);

        // Preparar la consulta para insertar ingredientes nuevos.
        $sqlInsertar = "INSERT INTO ingredientes (nombre)
                        VALUES (:nombre)";

        $consultaInsertar = $pdo->prepare($sqlInsertar);

        // Preparar la consulta para relacionar cada ingrediente con la receta.
        $sqlRelacion = "INSERT INTO `receta-ingredientes`
                            (id_receta, id_ingredientes, cantidad)
                        VALUES
                            (:id_receta, :id_ingredientes, :cantidad)";

        $consultaRelacion = $pdo->prepare($sqlRelacion);


        // Recorrer todos los ingredientes introducidos en el formulario.
        foreach ($ingredientes as $ingrediente) {

            // Buscar si el ingrediente ya está registrado en la base de datos.
            $consultaBuscar->execute([
                'nombre' => $ingrediente['nombre']
            ]);

            // Recuperar el resultado de la búsqueda.
            $resultado = $consultaBuscar->fetch();

            // Si el ingrediente ya existe, recuperar su identificador.
            if ($resultado) {

                $id_ingredientes = $resultado['id_ingredientes'];

            } else {

                // Si no existe, insertarlo en la tabla ingredientes.
                $consultaInsertar->execute([
                    'nombre' => $ingrediente['nombre']
                ]);

                // Recuperar el identificador del ingrediente recién insertado.
                $id_ingredientes = $pdo->lastInsertId();

            }

            // Relacionar el ingrediente con la receta y guardar su cantidad.
            $consultaRelacion->execute([
                'id_receta' => $id_receta,
                'id_ingredientes' => $id_ingredientes,
                'cantidad' => $ingrediente['cantidad']
            ]);

        }


        // Confirmar la transacción y guardar definitivamente todos los cambios.
        $pdo->commit();

        // Redirigir al listado de recetas indicando que se ha creado una nueva receta.
        header('Location: receta.php?mensaje=creada');
        exit;


    } catch (PDOException $e) {

        // Si se produce un error de base de datos, deshacer los cambios de la transacción.
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        // Guardar el mensaje técnico del error.
        $error = $e->getMessage();

    } catch (Exception $e) {

        // Si existe una transacción activa, deshacer los cambios.
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        // Registrar el error para poder consultarlo en los registros del servidor.
        error_log('Error al crear la receta: ' . $e->getMessage());

        // Mostrar un mensaje genérico al usuario.
        $error = 'No se pudo guardar la receta. Inténtalo de nuevo.';

    }

}


// Recuperar las categorías disponibles para mostrarlas en el formulario.
try {

    // Consultar los identificadores y nombres de las categorías ordenados alfabéticamente.
    $sql = "SELECT id_categoria, nombre_categoria
            FROM categoria
            ORDER BY nombre_categoria ASC";

    // Ejecutar la consulta y recuperar todas las categorías.
    $consulta = $pdo->query($sql);
    $categorias = $consulta->fetchAll();

} catch (PDOException $e) {

    // Registrar el error si no se pueden recuperar las categorías.
    error_log('Error al recuperar las categorías: ' . $e->getMessage());

    // Inicializar un array vacío para evitar errores al recorrer las categorías.
    $categorias = [];

    // Guardar un mensaje de error para mostrarlo en la página.
    $error = 'No se pudieron cargar las categorías.';

}


// Incluir la cabecera común de la aplicación.
include __DIR__ . '/../includes/header.php';

?>


<!-- Contenedor principal del formulario de creación de recetas. -->
<main class="container mt-5">

    <!-- Título de la página. -->
    <h1 class="text-center mb-4">Crear nueva receta</h1>

    <!-- Mostrar un mensaje de error si se ha producido algún problema. -->
    <?php if (!empty($error)): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>


    <!-- Mostrar el formulario únicamente si se han podido recuperar las categorías. -->
    <?php if (!empty($categorias)): ?>

        <!-- Formulario que envía los datos mediante POST a la misma página. -->
        <form action="" method="POST" id="form-receta">

            <!-- Campo para introducir el nombre de la receta. -->
            <div class="mb-3">

                <label for="nombre">Nombre de la receta</label>

                <!-- El nombre es obligatorio y debe tener entre 3 y 100 caracteres. -->
                <input type="text" id="nombre" name="nombre" required minlength="3" maxlength="100">

            </div>


            <!-- Campo para seleccionar la categoría de la receta. -->
            <div class="mb-3">

                <label for="id_categoria" class="form-label">Categoría</label>

                <select name="id_categoria" id="id_categoria" class="form-select" required>

                    <!-- Opción inicial que obliga a seleccionar una categoría. -->
                    <option value="">Selecciona una categoría</option>

                    <!-- Recorrer las categorías recuperadas de la base de datos. -->
                    <?php foreach ($categorias as $categoria): ?>

                        <!-- Mostrar cada categoría como una opción del selector. -->
                        <option value="<?= (int) $categoria['id_categoria'] ?>" <?= (string) $id_categoria === (string) $categoria['id_categoria'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($categoria['nombre_categoria']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- Campo para introducir una descripción de la receta. -->
            <div class="mb-3">

                <label for="descripcion" class="form-label">Descripción</label>

                <textarea name="descripcion" id="descripcion" class="form-control" rows="3" required><?= htmlspecialchars($descripcion) ?></textarea>

            </div>


            <!-- Campo para introducir la URL de la imagen de la receta. -->
            <div class="mb-3">

                <label for="imagen" class="form-label">URL de la imagen</label>

                <input type="url" name="imagen" id="imagen" class="form-control" maxlength="255" value="<?= htmlspecialchars($imagen) ?>" required>

            </div>


            <!-- Campo para introducir los ingredientes y sus cantidades. -->
            <div class="mb-3">

                <label for="ingredientes" class="form-label">Ingredientes y cantidades</label>

                <!-- Cada ingrediente debe escribirse en una línea con el formato Nombre | cantidad. -->
                <textarea name="ingredientes" id="ingredientes" class="form-control" rows="5" placeholder="Harina | 200 g&#10;Leche | 250 ml&#10;Huevos | 2 unidades" required><?= htmlspecialchars($ingredientesTexto) ?></textarea>

                <!-- Explicar al usuario el formato que debe utilizar. -->
                <small class="form-text text-muted">Introduce un ingrediente por línea, separando el nombre y la cantidad con |.</small>

            </div>


            <!-- Campo para introducir los pasos de preparación de la receta. -->
            <div class="mb-3">

                <label for="preparacion" class="form-label">Preparación</label>

                <textarea name="preparacion" id="preparacion" class="form-control" rows="6" placeholder="1. Primer paso. 2. Segundo paso." required><?= htmlspecialchars($preparacion) ?></textarea>

            </div>


            <!-- Botón para enviar el formulario y guardar la receta. -->
            <button type="submit" class="btn btn-primary">Guardar receta</button>

            <!-- Enlace para cancelar la operación y volver al listado de recetas. -->
            <a href="receta.php" class="btn btn-secondary">Cancelar</a>

        </form>

    <?php endif; ?>

</main>


<!-- Incluir el pie de página común de la aplicación. -->
<?php include __DIR__ . '/../includes/footer.php'; ?>
