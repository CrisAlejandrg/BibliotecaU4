<?php
class ControllerCategory extends Controller{
    private static ?ControllerCategory $instance = null;

    public static function getInstance(): self{
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositoryCategory();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("El ID del objeto no es válido");
        if($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if($object->getDescription() === "") throw new Exception("Se debe proporcionar una descripción");
        return true;
    }
    public function main():void{
        $listCategory = array();
        $errors = [];
        try{
            $listCategory = $this->getRepository()->getAll();
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/category/mainCategoryView.php");
        return;
    }
    public function new():void{
        $titleDlg = "Agregar información de categoría";
        $objCategory = new Category();
        $errors = [];
        try{
            if(!empty($_POST)){
                $objCategory->setId($_POST["id"]);
                $objCategory->setName($_POST["name"]);
                $objCategory->setDescription($_POST["description"]);
                $this->save($objCategory);
                header("Location: ./main");
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/category/dataCategoryView.php");
    }
    public function edit():void{
        $titleDlg = "Editar información de categoría";
        $objCategory = new Category();
        $errors = [];
        try{
            if(!empty($_POST)){
                $objCategory = $this->getRepository()->getById($_POST["id"]);
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/category/dataCategoryView.php");
    }
    public function delete():void{
        $errors = [];
        try{
            if(!empty($_POST)){
                $this->getInstance()->getRepository()->delete($_POST["id"]);
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        header("Location: ./main");
        return;
    }
}
?>