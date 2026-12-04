<?php
class ControllerLoan extends Controller
{
    private static ?ControllerLoan $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->requireAuth();
        $this->repository = new RepositoryLoan();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("El ID del objeto no es válido");
        if ($object->getBookId() <= 0) throw new Exception("Se debe seleccionar un libro");
        if ($object->getMemberId() <= 0) throw new Exception("Se debe seleccionar un miembro");
        if ($object->getLoanDate() === "") throw new Exception("Se debe proporcionar la fecha de préstamo");
        return true;
    }

    public function main(): void
    {
        $listLoan = array();
        $booksMap = [];
        $membersMap = [];
        $errors = [];
        try {
            $listLoan = $this->getRepository()->getAll();
            $repoBook = new RepositoryBook();
            foreach ($repoBook->getAll() as $b) {
                $booksMap[$b->getId()] = $b->getTitle();
            }
            $repoMember = new RepositoryMember();
            foreach ($repoMember->getAll() as $m) {
                $membersMap[$m->getId()] = $m->getFullName();
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/loan/mainLoanView.php");
        return;
    }

    public function new(): void
    {
        $titleDlg = "Agregar información de préstamo";
        $objLoan = new Loan();
        $listBook = [];
        $listMember = [];
        $errors = [];
        try {
            $repoBook = new RepositoryBook();
            $listBook = $repoBook->getAll();
            $repoMember = new RepositoryMember();
            $listMember = $repoMember->getAll();

            if (!empty($_POST)) {
                $objLoan->setId($_POST["id"]);
                $objLoan->setBookId((int)$_POST["book_id"]);
                $objLoan->setMemberId((int)$_POST["member_id"]);
                $objLoan->setLoanDate($_POST["loan_date"]);
                $objLoan->setReturnDate(!empty($_POST["return_date"]) ? $_POST["return_date"] : null);
                $objLoan->setStatus($_POST["status"] ?? "Prestado");
                $this->save($objLoan);
                $this->redirect("loan/main");
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/loan/dataLoanView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar información de préstamo";
        $objLoan = new Loan();
        $listBook = [];
        $listMember = [];
        $errors = [];
        try {
            $repoBook = new RepositoryBook();
            $listBook = $repoBook->getAll();
            $repoMember = new RepositoryMember();
            $listMember = $repoMember->getAll();

            if (!empty($_POST)) {
                $objLoan = $this->getRepository()->getById($_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/loan/dataLoanView.php");
    }

    public function delete(): void
    {
        $errors = [];
        try {
            if (!empty($_POST)) {
                $this->getInstance()->getRepository()->delete($_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        $this->redirect("loan/main");
    }
}
?>