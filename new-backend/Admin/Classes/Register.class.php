<?php
class Register extends MysqliConnect{

	private $email, $fname, $lname, $birth, $phone, $passw;

	/*************************************insert new user**************************************/

	/* Set Inputs */
	public function setSubscribeInfo($email, $fname, $lname, $birth, $phone, $passw){
		$this->email 	 = filter_var($email, FILTER_SANITIZE_STRING); 
		$this->birth 	 = $birth;
		$this->phone 	 = (int)$phone;
		$this->passw 	 = filter_var($passw, FILTER_SANITIZE_STRING); 
		$this->fname  	 = filter_var($fname, FILTER_SANITIZE_STRING); 
		$this->lname 	 = filter_var($lname, FILTER_SANITIZE_STRING);
		$this->md5 		 = md5(sha1($this->passw));
	}

	/* Insert Mobil Source */
	private function insertUser(){
		$source_val = "'$this->email', '$this->md5', '$this->phone', '$this->fname', '$this->lname', '$this->birth', now()";
		$this->insert('users','`email`, `user_pass`, `phone_num`, `fname`, `lname`, `date_birth`, `date_of_join`', $source_val);
		if($this->execute()){
			return TRUE;
		}else{
			return FALSE;
		}
	}

	/* Check if inputs Are Empty */
	private function checkInputs(){
		if(empty($this->email)){
			return FALSE;
		}elseif(empty($this->phone)){
			return FALSE;
		}elseif(empty($this->passw)){
			return FALSE;
		}elseif(empty($this->fname)){
			return FALSE;
		}elseif(empty($this->lname)){
			return FALSE;
		}else{
			return TRUE;
		}
	}

	private function checkEmail(){
        $this->query('user_id', "users", "WHERE `email` = '$this->email'");
        $this->execute();
        if($this->rowCount() == 0){
            return TRUE;
        }
        return FALSE;
    }

	public function VlidatUser(){

		if($this->checkInputs() == TRUE){
			if($this->checkEmail() == TRUE){
				if($this->insertUser() == TRUE){
					return TRUE;
				}
				return 2;
			}
			return 3;
		}
		return 4;

	}

}