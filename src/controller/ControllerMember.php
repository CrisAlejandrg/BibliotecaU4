<?php
class ControllerMember extends Controller
{
    private static ?ControllerMember $instance = null;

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
        $this->repository = new RepositoryMember();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("El ID del objeto no es válido");
        if ($object->getFullName() === "") throw new Exception("Se debe proporcionar el nombre completo");
        if ($object->getEmail() === "") throw new Exception("Se debe proporcionar un email");
        return true;
    }

    public function main(): void
    {
        $listMember = array();
        $errors = [];
        try {
            $listMember = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/member/mainMemberView.php");
        return;
    }

    public function new(): void
    {
        $titleDlg = "Agregar información de miembro";
        $objMember = new Member();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $objMember->setId($_POST["id"]);
                $objMember->setFullName($_POST["full_name"]);
                $objMember->setEmail($_POST["email"]);
                $objMember->setPhone($_POST["phone"]);
                $objMember->setActive(isset($_POST["active"]) ? (int)$_POST["active"] : 1);
                $this->save($objMember);
                $this->redirect("member/main");
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/member/dataMemberView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar información de miembro";
        $objMember = new Member();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $objMember = $this->getRepository()->getById($_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/member/dataMemberView.php");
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
        $this->redirect("member/main");
    }
}
?>