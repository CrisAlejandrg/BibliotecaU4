<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?=$titleDlg?></h2>
            <p class="text-muted">Proporciona los datos del miembro</p>
            <p class="text-error">
                <?php foreach($errors as $error){ ?><h5 style="color: #F54927;"><?=$error?></h5><?php } ?>
            </p>
            <form method="post" action="./new"> 
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="hidden" id="id" name="id" class="form-control" value="<?=$objMember->getId()?>" required>
                        <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Nombre completo" value="<?=$objMember->getFullName()?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="email" id="email" name="email" class="form-control" placeholder="Correo electrónico" value="<?=$objMember->getEmail()?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" id="phone" name="phone" class="form-control" placeholder="Teléfono" value="<?=$objMember->getPhone()?>">
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <select id="active" name="active" class="form-select">
                            <option value="1" <?=$objMember->getActive() == 1 ? 'selected' : ''?>>Activo</option>
                            <option value="0" <?=$objMember->getActive() == 0 ? 'selected' : ''?>>Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2"><input type="submit" class="btn btn-outline-primary"></div>
                    <div class="col-md-2"><a href="./main"><input type="button" class="btn btn-outline-secondary" value="Cancelar"></a></div>
                </div>
            </form>
        </div>
    </div>
</section>