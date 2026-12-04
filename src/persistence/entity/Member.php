<?php
class Member{
    private int $id;
    private string $full_name;
    private string $email;
    private string $phone;
    private int $active;

    public function __construct(){
        $this->id = 0;
        $this->full_name = "";
        $this->email = "";
        $this->phone = "";
        $this->active = 1;
    }
    public function getId():int{
        return $this->id;
    }
    public function setId(int $value):void{
        $this->id =$value;
    }
    public function getFullName():string{
        return $this->full_name;
    }
    public function setFullName(string $value):void{
        $this->full_name =$value;
    }
    public function getEmail():string{
        return $this->email;
    }
    public function setEmail(string $value):void{
        $this->email =$value;
    }
    public function getPhone():string{
        return $this->phone;
    }
    public function setPhone(string $value):void{
        $this->phone =$value;
    }
    public function getActive():int{
        return $this->active;
    }
    public function setActive(int $value):void{
        $this->active =$value;
    }
    public function toString(){
        return "[{$this->id}] {$this->full_name}";
    }
}
?>