<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Categorías</h2>
            <p class="text-muted">Listado de categorías del acervo</p>
            <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <input type="text" id="filter-carreras" class="form-control" placeholder="🔍 Filtrar categoría...">
                </div>
                <div class="col-md-3">
                    <a href="./new"><button class="btn btn-outline-primary btn-sm mt-2">Agregar nueva categoría</button></a>
                </div>
                <div class="col-md-12">
                    <p class="text-error"><?php foreach($errors as $error){ ?><h5 style="color: #F54927;"><?=$error?></h5><?php } ?></p>
                </div>
            </div>
        </div>
        <div class="row g-4" id="carreras-list">
            <?php foreach($listCategory as $category){ ?>
                <div class="col-md-4 carrera-card" data-nombre="<?=$category->getName()?>">
                    <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                        <div class="card-body p-4">
                            <div class="bg-primary text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fa-solid fa-tags fs-4"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-2"><?=$category->getName()?></h3>
                            <p class="text-muted small"><?=$category->getDescription()?></p>
                            <p class="text-left">
                                <button class="btn btn-outline-primary btn-sm mt-1 btn-carrera-info" data-carrera="<?=$category->getName()?>">Ver</button>
                                <form method="post" action="./edit">
                                    <input type="hidden" name="id" value="<?=$category->getId()?>" required>
                                    <button type="submit" class="btn btn-outline-warning btn-sm mt-1">Editar</button>
                                </form>
                                <form method="post" action="./delete">
                                    <input type="hidden" name="id" value="<?=$category->getId()?>" required>
                                    <button type="submit" class="btn btn-outline-danger btn-sm mt-1">Eliminar</button>
                                </form>
                            </p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>