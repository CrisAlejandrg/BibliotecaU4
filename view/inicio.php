<?php
$base = $base ?? rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($base === '/') {
    $base = '';
}
?>
<!-- Banner Hero / Inicio -->
<section id="inicio-hero" class="hero-section text-white text-center py-5 position-relative">
    <div class="container py-4 position-relative z-1">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-white fs-6 mb-3 fw-bold px-3 py-2 rounded-pill">¡Hola!</span>
                <h2 class="display-5 fw-bold mb-3 text-white">Bienvenido a la Biblioteca Digital</h2>
                <p class="lead mb-4">Consulta nuestro catálogo de libros, explora los autores registrados y gestiona los préstamos de la comunidad académica.</p>
                <a href="<?= htmlspecialchars($base) ?>/book/main" class="btn btn-warning btn-lg fw-bold px-4">Explorar Libros &rarr;</a>
            </div>
        </div>
    </div>
    <div class="hero-bg-overlay"></div>
</section>