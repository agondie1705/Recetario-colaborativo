
<?php
// Ruta base del proyecto para utilizarla desde cualquier página.
// Detectar automáticamente la ruta base del proyecto.
    $ruta_proyecto = str_replace('\\', '/', realpath(dirname(__DIR__)));
    $document_root = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));

    $ruta_base = substr($ruta_proyecto, strlen($document_root));
    $ruta_base = '/' . trim($ruta_base, '/');

    if ($ruta_base === '/') {
        $ruta_base = '';
    }
?>

<footer class="text-center py-4 mt-5">

    <p>
        Recetario Colaborativo · Proyecto académico DAW
    </p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="<?php echo $ruta_base; ?>/js/app.js" defer></script>

<script src="<?php echo $ruta_base; ?>/js/validaciones.js" defer></script>

<script src="<?php echo $ruta_base; ?>/js/cookies.js" defer></script>

</body>
</html>