<?php
    class ControllerAuthor extends Controller{

    private static ?ControllerAuthor $instance = null;

    public static function getInstance(): self{
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositoryAuthor();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if($object->getName() === "") throw new Exception("Se debe proporcionar el nombre del autor");
        if($object->getNationality() === "") throw new Exception("Se debe proporcionar la nacionalidad");
        return true;
    }
    public function main():void{
        $listAuthor = array();
        $errors = [];
        try{
            $listAuthor = $this->getRepository()->getAll();
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/author/mainAuthorView.php");
        return;
    }
    public function new():void{
        $titleDlg = "Agregar información de autor";
        $objAuthor = new Author();
        $errors = [];
        
        try{
            if(!empty($_POST)){
                $objAuthor->setId($_POST["id"]);
                $objAuthor->setName($_POST["name"]);
                $objAuthor->setNationality($_POST["nationality"]);
                $this->save($objAuthor);
                header("Location: ./main");
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/author/dataAuthorView.php");
    }
    public function edit():void{
        $titleDlg = "Editar información de autor";
        $objAuthor = new Author();
        $errors = [];
        
        try{
            if(!empty($_POST)){
                $objAuthor = $this->getRepository()->getById($_POST["id"]);
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/author/dataAuthorView.php");
    }
    public function delete():void{
        $errors = [];
        try{
            if(!empty($_POST)){
                $objAuthor = $this->getInstance()->getRepository()->delete($_POST["id"]);
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        header("Location: ./main");
        return;
    }
}
?>
