 <?php

interface DatabaseConnect{
public function select($colum, $table, $action, $other);
public function lastId();
public function update($table , $data , $colum, $id , $other);
public function delete($table , $colum , $id , $other);
public function insert($table , $colum , $value);
/*public function execute();
public function rowCount();
public function fetch();
public function fetchAll();*/
}