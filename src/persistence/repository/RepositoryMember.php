<?php
class RepositoryMember extends Repository{
    public function __construct(){
        $this->table = "member";
    }
    protected function toObject($row):Member{
        $obj = new Member();
        $obj->setId($row["id"]);
        $obj->setFullName($row["full_name"]);
        $obj->setEmail($row["email"]);
        $obj->setPhone($row["phone"] ?? "");
        $obj->setActive((int)$row["active"]);
        return $obj;
    }
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "full_name" => $object->getFullName(),
            "email" => $object->getEmail(),
            "phone" => $object->getPhone(),
            "active" => $object->getActive()
        ];
    }
}
?>