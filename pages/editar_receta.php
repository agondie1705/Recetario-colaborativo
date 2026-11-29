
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
    $nombre = '';
    $id_categoria = '';
    $descripcion = '';
    $imagen = '';
    $ingredientesTexto = '';
    $preparacion = '';

    try {

        // Recuperar la receta seleccionada
        $sql = "SELECT *
                FROM receta
                WHERE id_receta = :id_receta";

        $consulta = $pdo->prepare($sql);
        $consulta->execute(['id_receta' => $id_receta]);

        $receta = $consulta->fetch();

        if (!$receta) {
            header('Location: receta.php');
            exit;
        }

        // Recuperar los ingredientes de la receta
        $sql = "SELECT i.nombre, ri.cantidad
                FROM `receta-ingredientes` ri
                INNER JOIN ingredientes i
                    ON ri.id_ingredientes = i.id_ingredientes
                WHERE ri.id_receta = :id_receta";

        $consulta = $pdo->prepare($sql);
        $consulta->execute(['id_receta' => $id_receta]);

        $ingredientesActuales = $consulta->fetchAll();

        // Preparar los ingredientes para el formulario
        foreach ($ingredientesActuales as $ingrediente) {

            $ingredientesTexto .= $ingrediente['nombre'] . ' | ' . $ingrediente['cantidad'] . "\n";

        }

        // Recuperar los datos actuales de la receta
        $nombre = $receta['nombre'];
        $id_categoria = $receta['id_categoria'];
        $descripcion = $receta['descripcion'];
        $imagen = $receta['imagen'];
        $preparacion = $receta['preparacion'];

    } catch (PDOException $e) {

        error_log('Error al recuperar la receta: ' . $e->getMessage());

        $error = 'No se pudo recuperar la receta.';

    }

    // Procesar el formulario de edición
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {

        // Recuperar los datos enviados
        $nombre = trim($_POST['nombre'] ?? '');
        $id_categoria = filter_var($_POST['id_categoria'] ?? '', FILTER_VALIDATE_INT);
        $descripcion = trim($_POST['descripcion'] ?? '');
        $imagen = trim($_POST['imagen'] ?? '');
        $ingredientesTexto = trim($_POST['ingredientes'] ?? '');
        $preparacion = trim($_POST['preparacion'] ?? '');

        try {

            // Validar los campos obligatorios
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

            // Validar las longitudes máximas
            if (mb_strlen($nombre) > 100 || mb_strlen($imagen) > 255) {
                throw new Exception('El nombre o la imagen superan la longitud permitida.');
            }

            // Validar la URL de la imagen
            if (!filter_var($imagen, FILTER_VALIDATE_URL)) {
                throw new Exception('La URL de la imagen no es válida.');
            }

            // Comprobar que la categoría existe
            $sql = "SELECT id_categoria
                    FROM categoria
                    WHERE id_categoria = :id_categoria";

            $consulta = $pdo->prepare($sql);
            $consulta->execute(['id_categoria' => $id_categoria]);

            if (!$consulta->fetch()) {
                throw new Exception('La categoría seleccionada no existe.');
            }

            // Procesar los ingredientes introducidos
            $lineas = preg_split('/\r\n|\r|\n/', $ingredientesTexto);
            $ingredientes = [];

            foreach ($lineas as $linea) {

                $partes = explode('|', $linea);

                if (count($partes) !== 2) {
                    throw new Exception('Revisa el formato de los ingredientes. Utiliza: Nombre | cantidad.');
                }

                $nombreIngrediente = trim($partes[0]);
                $cantidad = trim($partes[1]);

                if ($nombreIngrediente === '' || $cantidad === '') {
                    throw new Exception('Cada ingrediente debe tener un nombre y una cantidad.');
                }

                if (mb_strlen($nombreIngrediente) > 100 || mb_strlen($cantidad) > 50) {
                    throw new Exception('El nombre de un ingrediente o su cantidad superan la longitud permitida.');
                }

                $ingredientes[] = [
                    'nombre' => $nombreIngrediente,
                    'cantidad' => $cantidad
                ];

            }

            // Iniciar la transacción
            $pdo->beginTransaction();

            // Actualizar los datos principales de la receta
            $sql = "UPDATE receta
                    SET nombre = :nombre,
                        descripcion = :descripcion,
                        imagen = :imagen,
                        preparacion = :preparacion,
                        id_categoria = :id_categoria
                    WHERE id_receta = :id_receta";

            $consulta = $pdo->prepare($sql);
            $consulta->execute([
                'nombre' => $nombre,
                'descripcion' => $descripcion,
                'imagen' => $imagen,
                'preparacion' => $preparacion,
                'id_categoria' => $id_categoria,
                'id_receta' => $id_receta
            ]);

            // Eliminar las relaciones anteriores de ingredientes
            $sql = "DELETE FROM `receta-ingredientes`
                    WHERE id_receta = :id_receta";

            $consulta = $pdo->prepare($sql);
            $consulta->execute(['id_receta' => $id_receta]);

            // Preparar consultas para gestionar los ingredientes
            $sqlBuscar = "SELECT id_ingredientes
                          FROM ingredientes
                          WHERE nombre = :nombre";

            $consultaBuscar = $pdo->prepare($sqlBuscar);

            $sqlInsertar = "INSERT INTO ingredientes (nombre)
                            VALUES (:nombre)";

            $consultaInsertar = $pdo->prepare($sqlInsertar);

            $sqlRelacion = "INSERT INTO `receta-ingredientes`
                                (id_receta, id_ingredientes, cantidad)
                            VALUES
                                (:id_receta, :id_ingredientes, :cantidad)";

            $consultaRelacion = $pdo->prepare($sqlRelacion);

            // Insertar las nuevas relaciones de ingredientes
            foreach ($ingredientes as $ingrediente) {

                $consultaBuscar->execute([
                    'nombre' => $ingrediente['nombre']
                ]);

                $resultado = $consultaBuscar->fetch();

                if ($resultado) {

                    $id_ingredientes = $resultado['id_ingredientes'];

                } else {

                    $consultaInsertar->execute([
                        'nombre' => $ingrediente['nombre']
                    ]);

                    $id_ingredientes = $pdo->lastInsertId();

                }

                // Relacionar el ingrediente con la receta
                $consultaRelacion->execute([
                    'id_receta' => $id_receta,
                    'id_ingredientes' => $id_ingredientes,
                    'cantidad' => $ingrediente['cantidad']
                ]);

            }

            // Confirmar la transacción
            $pdo->commit();

            // Redirigir al listado de recetas
            header('Location: detalle_receta.php?id=' . $id_receta . '&mensaje=actualizada');
            exit;

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('Error al actualizar la receta: ' . $e->getMessage());

            $error = 'No se pudo actualizar la receta. Inténtalo de nuevo.';

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = $e->getMessage();

        }

    }

    // Recuperar las categorías disponibles
    try {

        $sql = "SELECT id_categoria, nombre_categoria
                FROM categoria
                ORDER BY nombre_categoria ASC";

        $consulta = $pdo->query($sql);
        $categorias = $consulta->fetchAll();

    } catch (PDOException $e) {

        error_log('Error al recuperar las categorías: ' . $e->getMessage());

        $categorias = [];
        $error = 'No se pudieron cargar las categorías.';

    }

    include __DIR__ . '/../includes/header.php';

?>

<main class="container mt-5">

    <h1 class="text-center mb-4">Editar receta</h1>

    <?php if (!empty($error)): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <?php if (!empty($categorias)): ?>

        <form action="editar_receta.php?id=<?= (int) $id_receta ?>" method="POST">

            <!-- Nombre -->
            <div class="mb-3">

                <label for="nombre" class="form-label">Nombre de la receta</label>
                <input type="text" name="nombre" id="nombre" class="form-control" maxlength="100" value="<?= htmlspecialchars($nombre) ?>" required>

            </div>

            <!-- Categoría -->
            <div class="mb-3">

                <label for="id_categoria" class="form-label">Categoría</label>

                <select name="id_categoria" id="id_categoria" class="form-select" required>

                    <option value="">Selecciona una categoría</option>

                    <?php foreach ($categorias as $categoria): ?>

                        <option value="<?= (int) $categoria['id_categoria'] ?>" <?= (string) $id_categoria === (string) $categoria['id_categoria'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($categoria['nombre_categoria']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- Descripción -->
            <div class="mb-3">

                <label for="descripcion" class="form-label">Descripción</label>
                <textarea name="descripcion" id="descripcion" class="form-control" rows="3" required><?= htmlspecialchars($descripcion) ?></textarea>

            </div>

            <!-- Imagen -->
            <div class="mb-3">

                <label for="imagen" class="form-label">URL de la imagen</label>
                <input type="url" name="imagen" id="imagen" class="form-control" maxlength="255" value="<?= htmlspecialchars($imagen) ?>" required>

            </div>

            <!-- Ingredientes -->
            <div class="mb-3">

                <label for="ingredientes" class="form-label">Ingredientes y cantidades</label>
                <textarea name="ingredientes" id="ingredientes" class="form-control" rows="5" required><?= htmlspecialchars($ingredientesTexto) ?></textarea>
                <small class="form-text text-muted">Introduce un ingrediente por línea, separando el nombre y la cantidad con |.</small>

            </div>

            <!-- Preparación -->
            <div class="mb-3">

                <label for="preparacion" class="form-label">Preparación</label>
                <textarea name="preparacion" id="preparacion" class="form-control" rows="6" required><?= htmlspecialchars($preparacion) ?></textarea>

            </div>

            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="detalle_receta.php?id=<?= (int) $id_receta ?>" class="btn btn-secondary">Cancelar</a>

        </form>

    <?php endif; ?>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
