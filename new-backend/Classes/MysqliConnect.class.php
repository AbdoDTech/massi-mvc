<?php
abstract class MysqliConnect implements DatabaseConnect{
    private $dbhost  , $dbuser , $dbpass , $error , $stmt , $dbh;
    protected $option, $con, $id;
    
    /* connect to database using pdo */
    public function __construct() {
        $this->dbhost = DB_HOST;
        $this->dbuser = DB_USER;
        $this->dbpass = DB_PASS;
        $this->option = array(
            PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8',
        );

        try {
            $this->con = new PDO($this->dbhost, $this->dbuser, $this->dbpass, $this->option);
            $this->con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
        }catch (PDOException $e) {
            $this->error = $e->getMessage();
        }
    }

    /* secure select records from database */
    public function select($colum, $table, $action, $other = null) {
        $this->stmt = $this->con->prepare("SELECT {$colum} FROM `{$table}` {$other}");
        $this->stmt->execute();
        $existance = $this->stmt->rowCount();
        if($action === 'fetch' && $existance == 1){
            $result = $this->stmt->fetch();
        }elseif($action === 'fetchAll' && $existance > 0){
            $result = $this->stmt->fetchAll();
        }else {
            $result = $existance;
        }
        return $result;
    }

    /* secure insert to database */
    public function insert($table , $colum , $value) {
        $this->stmt = $this->con->prepare("INSERT INTO `{$table}` ({$colum}) VALUES ({$value})");
        if($this->stmt->execute()){
            $result = 0;
        }else {
            $result = 1;
        }
        return $result;
    }

    /* secure update for database */
    public function update($table , $data , $colum, $id , $other = null){
        $this->stmt = $this->con->prepare("UPDATE `{$table}` SET {$data} WHERE `{$colum}` = '{$id}' {$other}");
        if($this->stmt->execute()){
            $result = 0;
        }else {
            $result = 1;
        }
        return $result;
    }

    /* secure delete from database */
    public function delete($table, $colum, $id, $other = null) {
        $this->stmt = $this->con->prepare("DELETE FROM `{$table}` WHERE `{$colum}` = '{$id}' {$other}");
        if($this->stmt->execute()){
            $result = 0;
        }else {
            $result = 1;
        }
        return $result;
    }

    /* get last record id */
    public function lastId() {
        return $this->con->lastInsertId();
    }

    /*
    public function execute() {
        return $this->stmt->execute();
    }*/
    public function fetch() {
        return $this->stmt->fetch();
    }
    public function fetchAll() {
        return $this->stmt->fetchAll();
    }
    public function rowCount() {
        return $this->stmt->rowCount();
    }
    
}
?>