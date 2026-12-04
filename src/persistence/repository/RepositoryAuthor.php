<?php
class RepositoryAuthor extends Repository{
    public function __construct(){
        $this->table="author";
    }
    //convertir un array un objeto
    protected function toObject($row):Author{
        $obj = new Author();
            $obj->setId($row["id"]);
            $obj->setName($row["name"]);
            $obj->setNationality($row["nationality"]);
        return $obj;
    }
    //convertir un objeto un array la bd entrega esto trabaja con aray
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "nationality" => $object->getNationality()
        ];
    }
}
?>
