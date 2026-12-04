<?php
class Book{
    private int $id;
    private string $title;
    private string $author;
    private string $editorial;

    public function __construct(){
        $this->id=0;
        $this->title="";
        $this->author="";
        $this->editorial="";
    }
    public function getId():int{
        return $this->id;
    }
    public function setId(int $value):void{
        $this->id = $value;
    }
    public function getTitle():string{
        return $this->title;
    }
    public function setTitle(string $value):void{
        $this->title = $value;
    }
    public function getAuthor():string{
        return $this->author;
    }
    public function setAuthor(string $value):void{
        $this->author = $value;
    }
    public function getEditorial():string{
        return $this->editorial;
    }
    public function setEditorial(string $value):void{
        $this->editorial = $value;
    }
    //Generar la representacion en forma de cadena de texto de un objeto -- libro
    public function toString(){
        return "[{$this->id}] {$this->title}";
    }

}
?>
