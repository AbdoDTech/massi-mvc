<?php

class Login extends MysqliConnect {
	private $username , $password , $md5;
    
    public function setInput($username , $password){
        $this->username = $username;
        $this->password = $password;
        $this->md5      = md5(sha1($this->password));
    }
    
    private function checkInput(){
        if(empty($this->username)){
            return 1;
        }else if(empty($this->password)){
            return 2;
        }else if($this->checkUser() == 0){
            return 0;
        }else{
            return 3;
        }
        return FALSE;
    }
    
    private function checkUser(){
        $this->query('user_id', 'users', "WHERE `name` = '$this->username' AND `password` = '$this->md5'");
        $this->execute();
        if($this->rowCount() > 0){
            return 0;
        }
        return 5;
    }
    
    private function makeUserLogged(){
        if($this->checkUser() == 0){
            $this->query('*', 'users', "WHERE `name` = '$this->username' AND `password` = '$this->md5'");
            $this->execute();
            $user = $this->fetch();
            $admin = ($user['position'] == 1 ? TRUE : FALSE);
            $_SESSION['is_logged'] = TRUE;
            $_SESSION['user'] = [
                                'id' => $user['user_id'],
                                'name' => $user['name'],
                                'isAdmin' => $admin
            ];
            return 0;
        }
        return FALSE;
    }

    public function DisplayError(){
        if($this->checkInput() == 0){
            if($this->makeUserLogged() == 0){
            	return 0;
            }else{
                return 4;
            }
        }else{
            $res = $this->checkInput();
            return $res;
        }
    }
    
    public function setEditProfile($fname , $lname , $username , $password , $confirm){
        $this->fname    = $this->html($fname);
        $this->lname    = $this->html($lname);
        $this->username = $this->html($username);
        $this->password = $this->html($password);
        $this->confirm  = $this->html($confirm);
    }
    
    private function checkEditProfile(){
        if(!empty($this->password) or !empty($this->confirm)){
            echo "ياا ليه كدا ليه";
        }
    }
    public function dl(){
        if($this->checkEditProfile()){
            echo 'eww';
        }
    }
}