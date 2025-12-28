<?php

class Login extends MysqliConnect {
	private $email , $passw , $md5;
    
    public function setInput($email , $passw){
        $this->email    = filter_var($email, FILTER_SANITIZE_STRING);
        $this->passw    = filter_var($passw, FILTER_SANITIZE_STRING);
        $this->md5      = md5(sha1($this->passw));
    }
    
    private function checkInput(){
        if(empty($this->email)){
            $result['status'] = 0;
            $result['msg'] = 'Veuillez Saisir Votre Email';
        }elseif(empty($this->passw)){
            $result['status'] = 0;
            $result['msg'] = 'Veuillez Saisir Votre Mot de passe';
        }else{
            $result['status'] = 1;
        }
        return $result;
    }
    
    private function checkUser(){
        $this->query('*', 'admins', "WHERE `admin_name` = '$this->email' AND `admin_password` = '$this->md5'");
        $this->execute();
        if($this->rowCount() > 0){
            $result = $this->fetch();
        }else{
            $result = FALSE;
        }
        return $result;
    }
    
    private function makeUserLogged(){
        $admin = $this->checkUser();
        if($admin != FALSE){
            $_SESSION['admin_log'] = TRUE;
            $_SESSION['admin'] = [
                                'id' => $admin['admin_id'],
                                'name' => $admin['admin_name'],
                                'real_name' => $admin['full_name'],
                                'position' => $admin['role']
            ];
            $result['msg'] = 'Vous etes connecté';
            $result['status'] = 1;
        }else{
            $result['msg'] = 'Email ou mot de passe incorrect réessayer';
            $result['status'] = 0;
        }
        return $result;
    }

    public function DisplayError(){
        $result = $this->checkInput();
        if($result['status'] == 1){
        	$result = $this->makeUserLogged();
        }
        return $result;
    }
    
}