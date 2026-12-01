
<?php
// Detectar automáticamente la ruta base del proyecto
// para poder utilizarla desde cualquier página.

// Obtener la ruta absoluta de la carpeta principal del proyecto
// y sustituir las barras invertidas por barras normales.
$ruta_proyecto = str_replace('\\', '/', realpath(dirname(__DIR__)));

// Obtener la ruta absoluta de la carpeta raíz del servidor web
// y normalizar también sus separadores.
$document_root = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));

// Obtener la ruta relativa del proyecto respecto a la raíz del servidor.
$ruta_base = substr($ruta_proyecto, strlen($document_root));

// Añadir una barra al principio y eliminar las barras sobrantes.
$ruta_base = '/' . trim($ruta_base, '/');

// Si el proyecto está directamente en la raíz del servidor,
// dejar la ruta base vacía para evitar una barra adicional.
if ($ruta_base === '/') {
    $ruta_base = '';
}
?>

<!-- Pie de página de la aplicación. -->
<footer class="text-center py-4 mt-5">

    <!-- Nombre del proyecto y referencia a su finalidad académica. -->
    <p>
        Saboria · Comparte recetas, descubre sabores y cocina en comunidad.
    </p>

</footer>

<!-- Compartir la ruta base del proyecto con JavaScript. -->
<script>
    window.RUTA_BASE = <?= json_encode($ruta_base) ?>;
</script>

<!-- Cargar JavaScript de Bootstrap para permitir el funcionamiento del menú desplegable. -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Cargar el archivo JavaScript principal de la aplicación. -->
<script src="<?= $ruta_base ?>/js/app.js" defer></script>

<!-- Cargar el archivo encargado de gestionar las cookies y el tema visual. -->
<script src="<?= $ruta_base ?>/js/cookies.js" defer></script>

<!-- Cerrar las etiquetas principales del documento HTML. -->
</body>
</html>
