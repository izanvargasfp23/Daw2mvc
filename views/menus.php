<?php
if (!isset($lista_menus)) {
    $lista_menus = [];
}
?>

<!-- banner superior -->
<section class="w-100 p-0 m-0">
    <img src="img/webp/BannerMenu.webp" alt="Valorant Eats Menús Banner" class="banner-carta-img">
</section>

<!-- contenido principal -->
<main class="py-5">
    <div class="container contenedor-carta">
        
        <!-- enlace volver y titulo -->
        <div class="mb-4">
            <a href="index.php?controller=Home&action=index" class="btn-volver d-inline-block mb-2">
                ← VOLVER AL INICIO
            </a>
            <h2 class="titulo-seccion text-uppercase m-0">MENÚS</h2>
        </div>

        <!-- listado de menus -->
        <div class="row g-4 justify-content-center">
            <?php if (!empty($lista_menus)): ?>
                <?php foreach ($lista_menus as $menu): ?>
                    <?php 
                        $labels = ['PRIMERO', 'SEGUNDO', 'POSTRE', 'BEBIDA'];
                        $vpMenu = intval(round($menu['precio'] * 100));
                    ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 card-producto p-3">
                            
                            <!-- foto del menu -->
                            <img src="img/webp/<?= $menu['imagen'] ?>" class="card-img-top rounded-1 mb-3" alt="<?= $menu['nombre'] ?>">
                            
                            <div class="card-body p-0 d-flex flex-column justify-content-between">
                                <div>
                                    <small class="fw-bold text-uppercase d-block mb-1 text-danger">VALORANT EATS</small>
                                    
                                    <!-- nombre del menu -->
                                    <h3 class="card-title text-uppercase fw-bold mb-3">
                                        <?= $menu['nombre'] ?>
                                    </h3>

                                    <!-- platos que incluye -->
                                    <div class="border-top border-bottom border-secondary border-opacity-25 my-3">
                                        <?php foreach ($labels as $idx => $label): ?>
                                            <?php 
                                                $claseBorde = '';
                                                if ($idx < count($labels) - 1) {
                                                    $claseBorde = 'border-bottom border-secondary border-opacity-25';
                                                }
                                            ?>
                                            <div class="d-flex justify-content-between align-items-center py-2 <?= $claseBorde ?>">
                                                <span class="text-danger fw-bold small text-uppercase"><?= $label ?></span>
                                                <span class="text-white small text-uppercase fw-semibold text-end ms-3">
                                                    <?= $menu['platos'][$label] ?>
                                                </span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <!-- precio, puntos y boton -->
                                <div class="mt-3">
                                    <div class="d-flex flex-column align-items-end mb-3 info-precio-vp">
                                        <span class="texto-precio"><?= number_format($menu['precio'], 2, ',', '.') ?> €</span>
                                        <div class="d-inline-flex align-items-center gap-1 text-white-50 texto-vp">
                                            <span>+<?= $vpMenu ?></span>
                                            <img src="img/svg/Valorant_Point.svg" alt="VP" style="width: 16px; height: 16px;">
                                        </div>
                                    </div>
                                    <a href="index.php?controller=Carrito&action=add&id=<?= $menu['id'] ?>&type=menu" class="btn btn-valorant w-100 text-uppercase">
                                        AÑADIR AL CARRITO
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-white-50 py-5">
                    <p>No hay menús disponibles ahora mismo.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</main>