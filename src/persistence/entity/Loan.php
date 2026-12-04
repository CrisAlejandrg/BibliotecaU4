<?php
class Loan{
    private int $id;
    private int $book_id;
    private int $member_id;
    private string $loan_date;
    private ?string $return_date;
    private string $status;

    public function __construct(){
        $this->id = 0;
        $this->book_id = 0;
        $this->member_id = 0;
        $this->loan_date = "";
        $this->return_date = null;
        $this->status = "Prestado";
    }
    public function getId():int{
        return $this->id;
    }
    public function setId(int $value):void{
        $this->id = $value;
    }
    public function getBookId():int{
        return $this->book_id;
    }
    public function setBookId(int $value):void{
        $this->book_id = $value;
    }
    public function getMemberId():int{
        return $this->member_id;
    }
    public function setMemberId(int $value):void{
        $this->member_id = $value;
    }
    public function getLoanDate():string{
        return $this->loan_date;
    }
    public function setLoanDate(string $value):void{
        $this->loan_date = $value;
    }
    public function getReturnDate():?string{
        return $this->return_date;
    }
    public function setReturnDate(?string $value):void{
        $this->return_date = $value;
    }
    public function getStatus():string{
        return $this->status;
    }
    public function setStatus(string $value):void{
        $this->status = $value;
    }
    public function toString(){
        return "[{$this->id}] Libro #{$this->book_id} - Miembro #{$this->member_id}";
    }
}
?>