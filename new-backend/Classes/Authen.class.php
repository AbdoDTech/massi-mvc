<?php

class Authen extends MysqliConnect {
	private $email , $passw , $md5, $e_mail, $fname, $adress, $phone, $password;
    
    public function setInput($phone , $passw){
        $this->phone   = filter_var($phone, FILTER_SANITIZE_STRING);
        $this->passw    = filter_var($passw, FILTER_SANITIZE_STRING);
        $this->md5      = md5(sha1($this->passw));
    }
    
    private function checkInput(){
        $result = array();
        if(empty($this->phone)){
            $result['msg'] = 'Veuillez Saisir Votre Numero Telephone';
            $result['status'] = 1;
        }elseif(empty($this->passw)){
            $result['msg'] = 'Veuillez Saisir Votre Mot de passe';
            $result['status'] = 2;
        }else {
            $result['status'] = 0;
        }
        return $result;
    }
    
    private function checkUser(){
        $user = $this->select('*', 'users', 'fetch', "WHERE `phone_num` = '$this->phone' AND `user_pass` = '$this->md5'");
        return $user;
    }
    
    private function makeUserLogged($user){
        $_SESSION['is_logged'] = TRUE;
        $_SESSION['user'] = [
                            'id' => $user['user_id'],
                            'email' => $user['email'],
                            'first_name' => $user['fname'],
                            'phone' => $user['phone_num'],
                            'adress' => $user['adress']
                            ];
        $result['msg'] = 'Vous etes connecté';
        $result['status'] = 0;
        $result['id'] = $_SESSION['user']['id'];
        return $result;
    }

    public function loginUser(){        
        $result = $this->checkInput();
        if($result['status'] == 0){
            $check = $this->checkUser();
            if(is_array($check) && is_string($check['email'])){
                $result = $this->makeUserLogged($check);
            }else{
                $result['msg'] = 'Numero telephone ou mot de passe incorrect réessayer';
                $result['status'] = 3;
            }
        }
        return $result;
    }

/*******************************************************************************************************
************************************  start registration part  *****************************************
*******************************************************************************************************/
    /* Set Inputs */
    public function setSubscribeInfo($e_mail, $fname, $adress, $phone, $password){
        $this->e_mail    = filter_var($e_mail, FILTER_SANITIZE_STRING);
        $this->phone     = (int)$phone;
        $this->password  = filter_var($password, FILTER_SANITIZE_STRING); 
        $this->fname     = filter_var($fname, FILTER_SANITIZE_STRING); 
        $this->adress    = filter_var($adress, FILTER_SANITIZE_STRING);
        $this->md6       = md5(sha1($this->password));
    }

    /* Insert Mobil Source */
    private function insertUser(){
        $check = array();
        $source_val = "'$this->e_mail', '$this->md6', '$this->phone', '$this->fname', '$this->adress', now()";
        $col = '`email`, `user_pass`, `phone_num`, `fname`, `adress`, `date_of_join`';
        $result = $this->insert('users', $col, $source_val);
        $check = $this->createSession($result);
        return $check;
    }

    /* create session */
    private function createSession($result){
        if($result == 0){
            $last_id = $this->lastId();
            $_SESSION['is_logged'] = TRUE;
            $_SESSION['user'] = [
                                'id' => $last_id,
                                'email' => $this->e_mail,
                                'first_name' => $this->fname,
                                'phone' => $this->phone,
                                'adress' => $this->adress
                                ];
            $check['msg'] = 'Soyez Les Bienvenue '.$this->fname.' Dans Notre Famille';
            $check['status'] = 0;
        }else{
            $check['msg'] = 'Quelque Chose s\'est Mal Passé Essaie Encore';
            $check['status'] = 7;
        }
        return $check;
    }

    /* Check if inputs Are Empty */
    private function checkInputs(){
        $check = array();
        $condition = "WHERE `email` = '$this->e_mail'";
        $condition1 = "WHERE `phone_num` = '$this->phone'";
        if(empty($this->e_mail)){
            $check['msg'] = 'Veuillez Saisir Votre Email';
            $check['status'] = 1;
        }elseif(empty($this->phone)){
            $check['msg'] = 'Veuillez Saisir Votre Numero Telephon';
            $check['status'] = 2;
        }elseif(empty($this->password)){
            $check['msg'] = 'Veuillez Saisir un Mot d\'pass';
            $check['status'] = 3;
        }elseif(empty($this->fname)){
            $check['msg'] = 'Veuillez Saisir Votre Nom';
            $check['status'] = 4;
        }elseif(empty($this->adress)){
            $check['msg'] = 'Veuillez Saisir Votre Adress';
            $check['status'] = 5;
        }elseif($this->checkEmail($condition1) == 0){
            $check['msg'] = 'Cet Numero est déjà enregistré';
            $check['status'] = 7;
        }elseif($this->checkEmail($condition) == 0){
            $check['msg'] = 'Cet Email est déjà enregistré';
            $check['status'] = 6;
        }else{
            $check['status'] = 0;
        }

        return $check;

    }

    private function checkEmail($condition){
        $result = $this->select('user_id', "users", "rowCount", $condition);
        if($result > 0){
            return 0;
        }else{
            return 1;
        } 
    }

    public function VlidatUser(){
        $check = $this->checkInputs();
        if($check['status'] == 0){
            $check = $this->insertUser();       
        }
        return $check;
    }

/*******************************************************************************************************
*******************************  start updating user info part  ****************************************
*******************************************************************************************************/

    private $mail, $first_name, $last_name, $birth_date, $local, $numero, $motpass, $md7;

    /* Set Inputs */
    public function setupdatInfo($mail, $first_name, $last_name, $birth_date, $local, $numero, $motpass){
        $this->mail         = $mail;
        $this->firstName    = filter_var($first_name, FILTER_SANITIZE_STRING); 
        $this->lastName     = filter_var($last_name, FILTER_SANITIZE_STRING); 
        $this->birthDate    = $birth_date; 
        $this->local        = filter_var($local, FILTER_SANITIZE_STRING); 
        $this->motpass      = filter_var($motpass, FILTER_SANITIZE_STRING);
        $this->numero       = (int)$numero;
        $this->md7          = md5(sha1($this->motpass));
        $this->numLeng      = strlen((string)$numero);
    }

    /* Check if inputs Are Valide */
    private function checkUpdatInputs($id){
        $check = array();
        $condition = " WHERE `email` = '$this->mail' AND `user_id` != $id";
        if(empty($this->mail) || !filter_var($this->mail, FILTER_VALIDATE_EMAIL)){
            $check['msg'] = 'Veuillez Saisir Votre Email';
            $check['status'] = 1;
        }elseif(empty($this->firstName)){
            $check['msg'] = 'Veuillez Saisir Votre Nom';
            $check['status'] = 2;
        }elseif(empty($this->lastName)){
            $check['msg'] = 'Veuillez Saisir Votre Prénom';
            $check['status'] = 3;
        }elseif(empty($this->birthDate)){
            $check['msg'] = 'Veuillez Saisir Votre Date De Naissance';
            $check['status'] = 4;
        }elseif(empty($this->local)){
            $check['msg'] = 'Veuillez Saisir Votre Adress';
            $check['status'] = 5;
        }elseif(empty($this->motpass) || $this->ValidatePass($id, $this->md7) == 1){
            $check['msg'] = 'Veuillez Saisir Votre Mot d\'pass';
            $check['status'] = 6;
        }elseif($this->numero == 0 || empty($this->numero) || $this->numLeng != 10){
            $check['msg'] = 'Veuillez Saisir Votre Numero De Telphone';
            $check['status'] = 7;
        }elseif($this->checkEmail($condition) == 0){
            $check['msg'] = 'Cet Email est déjà enregistré';
            $check['status'] = 8;
        }else{
            $check['status'] = 0;
        }
        return $check;
    }

    private function ValidatePass($id, $pass){
        $condition = " WHERE user_id = '$id' AND user_pass = '$pass'";
        $result = $this->select('user_id', "users", "rowCount", $condition);
        if($result > 0){
            return 0;
        }else{
            return 1;
        } 
    }

    private function updatingUser($id){
        $data = "`email` = '$this->mail', 
                 `fname` = '$this->firstName', 
                 `lname` = '$this->lastName', 
                 `phone_num` = '$this->numero', 
                 `date_birth` = '$this->birthDate', 
                 `adress` = '$this->local'";

        $result = $this->update("users", $data , "user_id", $id);
        if($result == 0){
            $result['status'] = 0;
            $result['msg'] = 'Vos informations ont été mises à jour avec succès';
        }else{
            $result['status'] = 9;
            $result['msg'] = 'Vos Informations Ont Pas mises à Jour Essayer Plus Tard';
        }
        return $result;
    }

    public function updateUserInfo($id){
        $result = $this->checkUpdatInputs($id);
        if($result['status'] == 0){
            $result = $this->updatingUser($id);
        }
        return $result;
    }

/*******************************************************************************************************
***********************************  start updating user password  *************************************
*******************************************************************************************************/

    private function updatePassword($newpass, $id){
        $pass = md5(sha1($newpass));
        $data = "`user_pass` = '$pass'";
        $result = $this->update("users", $data , "user_id", $id);
        if($result == 0){
            $result['status'] = 0;
            $result['msg'] = 'Vous Avez Change Votre Mot De Pass';
        }else{
            $result['status'] = 1;
            $result['msg'] = 'Mot De Pass Pas Change Essayer Plus Tard';
        }
        return $result;
    }

    public function changePass($newpass, $confpass, $oldpass, $id){
        if($newpass === $confpass){
            $pass = md5(sha1($oldpass));
            $result = $this->ValidatePass($id, $pass);
            if($result == 0){
                $result = $this->updatePassword($newpass, $id);
            }else{
                $result['status'] = 2;
                $result['msg'] = 'Veuillez Saisir Votre Ancien Mot d\'pass Correctement';
            }
        }else{
            $result['status'] = 3;
            $result['msg'] = 'confirmation error';
        }
        return $result;
    }

/*******************************************************************************************************
************************************  start cookie authuntication **************************************
*******************************************************************************************************/

    public function logUserDynamic($id){
        $result = $this->select('*', 'users', "rowCount", "WHERE `user_id` = '$id'");
        if($result == 0){
            $user = $this->fetch();
            $_SESSION['is_logged'] = TRUE;
            $_SESSION['user'] = [
                            'id' => $user['user_id'],
                            'email' => $user['email'],
                            'first_name' => $user['fname'],
                            'phone' => $user['phone_num'],
                            'adress' => $user['adress']
                            ];
            $result['status'] = 0;
            setcookie('dely-loged', $user['user_id'], time() + (86400 * 30), "/");
        }else{
            $result['status'] = 1;
        }
        return $result;
    }

    public function insertVisiteur(){
        $col = "`visitur_ip`, `visit_date`";
        $data = "'1919', now()";
        $result = $this->insert('visiturs', $col, $data);
        if($result ==0){
            $id = $this->lastId();
            $fakid = $id.'-v'; 
            return $fakid;
        }
    }
}