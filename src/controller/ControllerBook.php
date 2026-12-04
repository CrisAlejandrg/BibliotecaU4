<?php
    class ControllerBook extends Controller{

    private static ?ControllerBook $instance = null;

    public static function getInstance(): self{
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositoryBook();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if($object->getTitle() === "") throw new Exception("Se debe proporcionar el título del libro");
        if($object->getAuthor() === "") throw new Exception("Se debe proporcionar el autor del libro");
        if($object->getEditorial() === "") throw new Exception("Se debe proporcionar la editorial");
        return true;
    }
    public function main():void{
        $listBook = array();
        $errors = [];
        try{
            $listBook = $this->getRepository()->getAll();
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/book/mainBookView.php");
        return;
    }
    public function new():void{
        $titleDlg = "Agregar información de libro";
        $objBook = new Book();
        $errors = [];
        
        try{
            if(!empty($_POST)){
                $objBook->setId($_POST["id"]);
                $objBook->setTitle($_POST["title"]);
                $objBook->setAuthor($_POST["author"]);
                $objBook->setEditorial($_POST["editorial"]);
                $this->save($objBook);
                header("Location: ./main");
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/book/dataBookView.php");
    }
    public function edit():void{
        $titleDlg = "Editar información de libro";
        $objBook = new Book();
        $errors = [];
        
        try{
            if(!empty($_POST)){
                $objBook = $this->getRepository()->getById($_POST["id"]);
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/book/dataBookView.php");
    }
    public function delete():void{
        $errors = [];
        try{
            if(!empty($_POST)){
                $objBook = $this->getInstance()->getRepository()->delete($_POST["id"]);
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        header("Location: ./main");
        return;
    }
}
?>
