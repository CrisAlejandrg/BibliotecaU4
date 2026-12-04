<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?=$titleDlg?></h2>
            <p class="text-muted">Proporciona los datos del préstamo</p>
            <p class="text-error">
                <?php foreach($errors as $error){ ?><h5 style="color: #F54927;"><?=$error?></h5><?php } ?>
            </p>
            <form method="post" action="./new"> 
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="hidden" id="id" name="id" class="form-control" value="<?=$objLoan->getId()?>" required>
                        <select id="book_id" name="book_id" class="form-select" required>
                            <option value="">Selecciona un libro...</option>
                            <?php foreach($listBook as $book){ ?>
                                <option value="<?=$book->getId()?>" <?=$objLoan->getBookId() == $book->getId() ? 'selected' : ''?>>
                                    <?=$book->getTitle()?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <select id="member_id" name="member_id" class="form-select" required>
                            <option value="">Selecciona un miembro...</option>
                            <?php foreach($listMember as $member){ ?>
                                <option value="<?=$member->getId()?>" <?=$objLoan->getMemberId() == $member->getId() ? 'selected' : ''?>>
                                    <?=$member->getFullName()?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6 text-start">
                        <label class="form-label small text-muted">Fecha de préstamo</label>
                        <input type="date" id="loan_date" name="loan_date" class="form-control" value="<?=$objLoan->getLoanDate()?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6 text-start">
                        <label class="form-label small text-muted">Fecha de devolución (opcional)</label>
                        <input type="date" id="return_date" name="return_date" class="form-control" value="<?=$objLoan->getReturnDate() ?? ''?>">
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <select id="status" name="status" class="form-select" required>
                            <option value="Prestado" <?=$objLoan->getStatus() === 'Prestado' ? 'selected' : ''?>>Prestado</option>
                            <option value="Devuelto" <?=$objLoan->getStatus() === 'Devuelto' ? 'selected' : ''?>>Devuelto</option>
                            <option value="Vencido" <?=$objLoan->getStatus() === 'Vencido' ? 'selected' : ''?>>Vencido</option>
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