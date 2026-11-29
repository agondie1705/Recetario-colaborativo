
<?php

    define('ACCESO_PERMITIDO', true);
    require_once __DIR__ . '/../includes/conexion.php';

    $error = '';
    $nombre = '';
    $id_categoria = '';
    $descripcion = '';
    $imagen = '';
    $ingredientesTexto = '';
    $preparacion = '';

    // Procesar el formulario
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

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

            // Insertar la receta
            $sql = "INSERT INTO receta
                        (nombre, descripcion, imagen, preparacion, id_categoria)
                    VALUES
                        (:nombre, :descripcion, :imagen, :preparacion, :id_categoria)";

            $consulta = $pdo->prepare($sql);
            $consulta->execute([
                'nombre' => $nombre,
                'descripcion' => $descripcion,
                'imagen' => $imagen,
                'preparacion' => $preparacion,
                'id_categoria' => $id_categoria
            ]);

            // Recuperar el ID de la receta creada
            $id_receta = $pdo->lastInsertId();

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

            // Insertar o recuperar cada ingrediente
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
            header('Location: receta.php?mensaje=creada');
            exit;

        } catch (Exception $e) {

            // Deshacer los cambios si existe una transacción activa
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = $e->getMessage();

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('Error al crear la receta: ' . $e->getMessage());

            $error = 'No se pudo guardar la receta. Inténtalo de nuevo.';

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

    <h1 class="text-center mb-4">Crear nueva receta</h1>

    <?php if (!empty($error)): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <?php if (!empty($categorias)): ?>

        <form action="" method="POST">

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
                <textarea name="ingredientes" id="ingredientes" class="form-control" rows="5" placeholder="Harina | 200 g&#10;Leche | 250 ml&#10;Huevos | 2 unidades" required><?= htmlspecialchars($ingredientesTexto) ?></textarea>
                <small class="form-text text-muted">Introduce un ingrediente por línea, separando el nombre y la cantidad con |.</small>

            </div>

            <!-- Preparación -->
            <div class="mb-3">

                <label for="preparacion" class="form-label">Preparación</label>
                <textarea name="preparacion" id="preparacion" class="form-control" rows="6" placeholder="1. Primer paso. 2. Segundo paso." required><?= htmlspecialchars($preparacion) ?></textarea>

            </div>

            <button type="submit" class="btn btn-primary">Guardar receta</button>
            <a href="receta.php" class="btn btn-secondary">Cancelar</a>

        </form>

    <?php endif; ?>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
