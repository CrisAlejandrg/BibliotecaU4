<?php
class RepositoryLoan extends Repository{
    public function __construct(){
        $this->table = "loan";
    }
    protected function toObject($row):Loan{
        $obj = new Loan();
        $obj->setId($row["id"]);
        $obj->setBookId((int)$row["book_id"]);
        $obj->setMemberId((int)$row["member_id"]);
        $obj->setLoanDate($row["loan_date"]);
        $obj->setReturnDate($row["return_date"] ?? null);
        $obj->setStatus($row["status"]);
        return $obj;
    }
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "book_id" => $object->getBookId(),
            "member_id" => $object->getMemberId(),
            "loan_date" => $object->getLoanDate(),
            "return_date" => $object->getReturnDate() === "" ? null : $object->getReturnDate(),
            "status" => $object->getStatus()
        ];
    }
}
?>