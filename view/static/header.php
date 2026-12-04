<?php $base = $base ?? rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); ?>
<!-- Cabecera Principal -->
<header class="bg-dark text-white py-3 border-bottom border-warning border-3">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <img src="<?=$base?>/resources/imagenes/logo.png" alt="Logotipo oficial Biblioteca" class="logo-img rounded bg-white p-1" style="height: 55px; width: auto;" onerror="this.src='https://via.placeholder.com/55?text=LIBROS'">
            <h1 class="h4 mb-0 fw-bold text-light">Biblioteca JCA</h1>
        </div>
        <nav aria-label="Portales de acceso">
            <ul class="nav align-items-center">
                <?php if (empty($_SESSION["login"]) || (int)$_SESSION["login"] !== 1): ?>
                    <li class="nav-item">
                        <a href="<?=$base?>/user/login" class="btn btn-sm btn-outline-warning ms-2">
                            <i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar Sesión
                        </a>
                    </li>
                <?php else: 
                    $username = $_SESSION["userName"] ?? "";
                    $useremail = $_SESSION["userEmail"] ?? "";
                ?>
                    <li class="nav-item text-light small me-2">
                        <i class="fa-solid fa-user-check text-warning me-1"></i><?= htmlspecialchars($username) ?>
                    </li>
                    <li class="nav-item">
                        <a href="<?=$base?>/user/logout" class="btn btn-sm btn-outline-warning ms-2">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar Sesión
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>