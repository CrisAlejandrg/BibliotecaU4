<?php
class Author{
    private int $id;
    private string $name;
    private string $nationality;

    public function __construct(){
        $this->id=0;
        $this->name="";
        $this->nationality="";
    }
    public function getId():int{
        return $this->id;
    }
    public function setId(int $value):void{
        $this->id = $value;
    }
    public function getName():String{
        return $this->name;
    }
    public function setName(string $value):void{
        $this->name = $value;
    }
    public function getNationality():string{
        return $this->nationality;
    }
    public function setNationality(string $value):void{
        $this->nationality = $value;
    }
    //Generar la representacion en forma de cadena de texto de un objeto -- autor
    public function toString(){
        return "[{$this->id}] {$this->name}";
    }

}
?>
