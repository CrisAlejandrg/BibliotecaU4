<?php $base = $base ?? rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); ?>
<!-- Navegación Principal -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm" aria-label="Navegación Principal">
    <div class="container">
        <h2 class="visually-hidden">Navegación Principal</h2>
        <a class="navbar-brand d-lg-none fw-bold" href="#inicio">Biblioteca</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 justify-content-around fw-semibold">
                <li class="nav-item"><a class="nav-link active" href="<?=$base?>/"><i class="fa-solid fa-house me-1"></i> Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="<?=$base?>/metricas"><i class="fa-solid fa-chart-simple me-1"></i> Estadísticas</a></li>
                <li class="nav-item"><a class="nav-link" href="<?=$base?>/book/main"><i class="fa-solid fa-book me-1"></i> Libros</a></li>
                <li class="nav-item"><a class="nav-link" href="<?=$base?>/author/main"><i class="fa-solid fa-feather-pointed me-1"></i> Autores</a></li>
                <li class="nav-item"><a class="nav-link" href="<?=$base?>/category/main"><i class="fa-solid fa-tags me-1"></i> Categorías</a></li>
                
                <?php if (isset($_SESSION["login"]) && (int)$_SESSION["login"] === 1): ?>
                    <li class="nav-item"><a class="nav-link" href="<?=$base?>/member/main"><i class="fa-solid fa-id-card me-1"></i> Miembros</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?=$base?>/loan/main"><i class="fa-solid fa-handshake me-1"></i> Préstamos</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?=$base?>/user/main"><i class="fa-solid fa-users me-1"></i> Usuarios</a></li>
                <?php endif; ?>

                <li class="nav-item"><a class="nav-link" href="<?=$base?>/noticias"><i class="fa-solid fa-newspaper me-1"></i> Noticias</a></li>
                <li class="nav-item"><a class="nav-link" href="#contacto"><i class="fa-solid fa-envelope me-1"></i> Contacto</a></li>
            </ul>
        </div>
    </div>
</nav>