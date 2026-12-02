<?php
$codigo = 404;
if (isset($errorCode)) {
    $codigo = (int) $errorCode;
}

$titulo = "Ha ocurrido un error";
if ($codigo == 400) {
    $titulo = "Petición incorrecta";
} elseif ($codigo == 403) {
    $titulo = "Acceso denegado";
} elseif ($codigo == 404) {
    $titulo = "Página no encontrada";
} elseif ($codigo == 500) {
    $titulo = "Error interno del servidor";
}

$mensaje = "La página que buscas no está disponible.";
if (isset($errorMessage) && $errorMessage != "") {
    $mensaje = $errorMessage;
}
?>

<div class="container my-5 text-white">
    <div class="bg-dark border border-danger rounded p-5 mx-auto text-center" style="max-width: 550px;">
        <h1 class="display-3 fw-bold text-danger mb-2">Error <?php echo $codigo; ?></h1>
        <h2 class="h4 mb-3"><?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?></h2>
        <p class="text-secondary mb-4"><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></p>

        <div class="d-flex justify-content-center gap-2">
            <a href="index.php?controller=Home&action=index" class="btn btn-danger">Volver al inicio</a>
            <a href="index.php?controller=Producto&action=carta" class="btn btn-outline-light">Ver la carta</a>
        </div>
    </div>
</div>