<?php
class RepositoryBook extends Repository{
    public function __construct(){
        $this->table="book";
    }
    //convertir un array un objeto
    protected function toObject($row):Book{
        $obj = new Book();
            $obj->setId($row["id"]);
            $obj->setTitle($row["title"]);
            $obj->setAuthor($row["author"]);
            $obj->setEditorial($row["editorial"]);
        return $obj;
    }
    //convertir un objeto un array la bd entrega esto trabaja con aray
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "title" => $object->getTitle(),
            "author" => $object->getAuthor(),
            "editorial" => $object->getEditorial()
        ];
    }
}
?>
