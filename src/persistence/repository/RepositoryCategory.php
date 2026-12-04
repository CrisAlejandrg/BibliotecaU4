<?php
class RepositoryCategory extends Repository{
    public function __construct(){
        $this->table = "category";
    }
    protected function toObject($row):Category{
        $obj = new Category();
        $obj->setId($row["id"]);
        $obj->setName($row["name"]);
        $obj->setDescription($row["description"]);
        return $obj;
    }
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "description" => $object->getDescription()
        ];
    }
}
?>