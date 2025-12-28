<?php

class Pagination extends MysqliConnect{
    
    public function totalPage($id, $table , $other = null , $perPage){
        $this->query($id, $table , $other);
        $this->execute();
        $tableCount = $this->rowCount();
        $count_page = ceil($tableCount / $perPage);
        return $count_page;
    }
}