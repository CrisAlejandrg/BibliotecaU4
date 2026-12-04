<?php
$base = $base ?? rtrim(str_replace("\\", "/", dirname($_SERVER['SCRIPT_NAME'])), '/');
$errors = $errors ?? [];
$email = $email ?? '';
?>
<section id="login" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Login de usuarios</h2>
            <p class="text-muted">Proporciona los datos para autenticarse con tus credenciales de acceso</p>

            <!-- Sección de errores -->
            <div class="text-error">
                <?php foreach ($errors as $error) { ?>
                    <h5 style="color: #F54927;"><?= htmlspecialchars((string)$error) ?></h5>
                <?php } ?>
            </div>

            <form method="post" action="<?=$base?>/user/login">
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="email" id="email" name="email" class="form-control" placeholder="Proporciona el email" value="<?= htmlspecialchars((string)$email) ?>" required>
                    </div>
                </div>

                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="password" id="password" name="password" class="form-control" placeholder="Proporciona el password" required>
                    </div>
                </div>

                <div class="row justify-content-center mt-3">
                    <div class="col-md-2">
                        <input type="submit" class="btn btn-outline-primary" value="Iniciar sesión">
                    </div>
                    <div class="col-md-2">
                        <a href="<?=$base?>/" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>