<?php

class Users extends MysqliConnect{
	protected $farstname , $lastname , $email , $password , $confirm , $id , $admin;
    
    public function setInput($username , $password , $confirm = null , $id = null , $admin = null){
        $this->username     = $username;
        $this->password     = $password;
        $this->confirm      = $confirm;
        $this->id           = (int)$id;
        $this->admin        = $admin;
    }
    
    public function checkUserProfile($id){
        if($_SESSION['user']['id'] != $id){
            if($_SESSION['user']['isAdmin'] == TRUE){
                return $this->getUserData($id);
            }else{
                return 1;
            }
        }else{
            return $this->getUserData($id);
        }
    }

    public function checkNewadd($usere, $password){
        if(empty($usere)){
            return 2;
        }else if(empty($password)){            
            return 3;
        }
    }

    public function newAdd($usere, $value){
        if($this->checktUserExist($usere) == 1){            
            if($this->insertuser($value) == 1){
                return 1;
            }else{
                return 0;
            }
        }else{
            return 2;
        }
    }

    private function checktUserExist($usere){
        $this->query('user_id', 'users', "WHERE name = '{$usere}'");
        $this->execute();
        if($this->rowCount() > 0){
            return 0;
        }else{
            return 1;
        }
        
    }

    private function insertuser($value){
        $this->insert('users', 'name, password, position', $value);
        if($this->execute()){
            return 1;
        }else{
            return 0;
        }
    }

    public function getUserById($id){
        $user = $this->getUserData($id);
        return $user;
    }
    
    private function getUserData($id){
        $this->query('user_id, name, password, position', 'users', "WHERE `user_id` = '{$id}'");
        $this->execute();
        if($this->rowCount() > 0){
            $user = $this->fetch();
        }else{
            $user = null;
        }
        return $user;
    }

    public function DisplayError(){
        if($this->checkInput() == 0){
            if($this->updateUser() == 0){
                return 0;
            }else{
                return $this->updateUser();
            }
        }else{
            return $this->checkInput();
        }
    }

    public function checkInput(){
        if(empty($this->username)){
            return 1;
        }else if(!empty($this->password) or !empty ($this->confirm)){
            if($this->password !== $this->confirm){
                return 2;
            }
            return 0;
        }else{
            return 0;
        }
    }
    
    private function updateUser(){
        $admin = ($this->admin != NULL and $this->admin == 1 ? 1 : 0);
        if($this->password != NULL){
        $password = md5(sha1($this->password));
            $data = "`name`='$this->username',`password`='$password' , `position` = '$admin'";
        }else{
            $data = "`name`='$this->username',`position` = '$admin'";
        }
        if($this->id == NULL){
            $id = $_SESSION['user']['id'];
        }else{
            $id = $this->id;
        }
        $this->update('users', $data, 'user_id', $id);
        if($this->execute()){
            if($this->id == NULL || $this->id == $_SESSION['user']['id']){
                unset($_SESSION['user']['username']);     
                $_SESSION['user']['username'] = $this->username;
            }
            return 0;
        }
    }
    
    public function getAllUsers($other = null){
        $this->query('user_id, name , position', "users" , $other);
        if($this->execute() and $this->rowCount() > 0){
            while ($users = $this->fetch()){
                $user[] = $users;
            }
            return $user;
        }
        return NULL;
    }
    
    public function deleteUser($id){
        $this->query('user_id', 'users', "WHERE `user_id` = '{$id}'");
        if($this->execute() and $this->rowCount() > 0){
            $this->delete('users', 'user_id', $id);
            if($this->execute()){
                return TREU;
            }
        }else{
            header("location: index.php");
        }
    }
    
    public function usersCount(){
        $this->query('id', 'users');
        $this->execute();
        return $this->rowCount();
    }
}