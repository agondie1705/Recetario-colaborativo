
<?php

// Función reutilizable para escapar caracteres especiales
// y evitar que el texto introducido se interprete como código HTML.
// ENT_QUOTES también convierte las comillas simples y dobles.
function escapar($texto) {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}


// Función encargada de obtener todas las categorías
// almacenadas en la tabla categoria de la base de datos.
function obtenerCategorias($pdo) {

    // Definir la consulta SQL para recuperar el identificador
    // y el nombre de cada categoría.
    $sql = "SELECT id_categoria, nombre_categoria
            FROM categoria
            ORDER BY nombre_categoria ASC";

    // Ejecutar la consulta directamente mediante PDO.
    // No necesita parámetros porque no recibe datos externos.
    $consulta = $pdo->query($sql);

    // Recuperar y devolver todas las categorías encontradas.
    return $consulta->fetchAll();
}


// Función encargada de obtener las recetas de la base de datos.
// Permite aplicar filtros opcionales por nombre y categoría.
function obtenerRecetas($pdo, $busqueda = '', $categoria = '') {

    // Consulta SQL inicial para recuperar los datos de las recetas
    // junto con el nombre de la categoría a la que pertenecen.
    $sql = "SELECT
                r.id_receta,
                r.nombre,
                r.descripcion,
                r.imagen,
                c.nombre_categoria AS categoria
            FROM receta r
            INNER JOIN categoria c
                ON r.id_categoria = c.id_categoria
            WHERE 1=1";

    // Crear un array vacío para almacenar los parámetros
    // que se utilizarán en la consulta preparada.
    $parametros = [];


    // Comprobar si se ha introducido un término de búsqueda.
    if ($busqueda !== '') {

        // Añadir una condición para buscar coincidencias parciales
        // en el nombre de las recetas mediante el operador LIKE.
        $sql .= " AND r.nombre LIKE :busqueda";

        // Añadir el término de búsqueda al array de parámetros.
        // Los porcentajes permiten encontrar coincidencias
        // aunque el texto aparezca al principio, en medio o al final.
        $parametros[':busqueda'] = '%' . $busqueda . '%';
    }


    // Comprobar si se ha seleccionado una categoría.
    if ($categoria !== '') {

        // Añadir una condición para recuperar únicamente
        // las recetas pertenecientes a la categoría seleccionada.
        $sql .= " AND r.id_categoria = :categoria";

        // Convertir el identificador de categoría a entero
        // y añadirlo al array de parámetros.
        $parametros[':categoria'] = (int) $categoria;
    }


    // Ordenar las recetas alfabéticamente por su nombre.
    $sql .= " ORDER BY r.nombre ASC";


    // Preparar la consulta SQL para evitar inyecciones SQL.
    $consulta = $pdo->prepare($sql);

    // Ejecutar la consulta enviando los parámetros correspondientes.
    $consulta->execute($parametros);


    // Recuperar y devolver todas las recetas que cumplen los filtros.
    return $consulta->fetchAll();
}
