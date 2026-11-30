<?php

// funcion que se podria reutilizar para depurar 
function escapar($texto) {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}
// Obtener todas las categorías(tabla categoria) de la base de datos
function obtenerCategorias($pdo) {

    $sql = "SELECT id_categoria, nombre_categoria
            FROM categoria
            ORDER BY nombre_categoria ASC";

    $consulta = $pdo->query($sql);

    return $consulta->fetchAll();
}
// Obtener recetas de la base de datos con filtros opcionales
function obtenerRecetas($pdo, $busqueda = '', $categoria = '') {

    // Consulta inicial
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

    //Preparar los parámetros
    $parametros = [];

    //Añadir condición para buscar por nombre
    if ($busqueda !== '') {
        //si sql es una cadena vacía, no se añade la condición de búsqueda
        // Se utiliza LIKE para buscar coincidencias parciales
        $sql .= " AND r.nombre LIKE :busqueda";
        $parametros[':busqueda'] = '%' . $busqueda . '%';
    }

    //Añadir condición para filtrar por categoría
    if ($categoria !== '') {
        $sql .= " AND r.id_categoria = :categoria";
        $parametros[':categoria'] = (int) $categoria;
    }

    //Ordenar los resultados
    $sql .= " ORDER BY r.nombre ASC";

    //Preparar y ejecutar la consulta
    $consulta = $pdo->prepare($sql);
    $consulta->execute($parametros);

    //Devolver las recetas encontradas
    return $consulta->fetchAll();
}