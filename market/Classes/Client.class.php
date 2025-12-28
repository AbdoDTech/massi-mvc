<?php

class Client extends MysqliConnect {
	private $email, $user_pass, $phone_num, $fname, $lname, $date_birth, $adress;

	public function setClientInfo($email, $user_pass, $phone_num, $fname, $lname, $date_birth, $adress) {
		$this->email    	= $email;
		$this->user_pass    = $user_pass;
		$this->phone_num    = $phone_num;
		$this->fname   	 	= $fname;
		$this->lname    	= $lname;
		$this->date_birth   = $date_birth;
		$this->adress    	= $adress;
		$this->md5    		= md5(sha1($this->user_pass));
	}

	/* Check if inputs Are Empty */
	public function checkInputs(){
		if(empty($this->email)){
			$cheks = 'SVP Entre votr Email';
		}elseif(empty($this->phone_num)){
			$cheks = 'SVP Entre votr numero d\'telephone';
		}elseif(empty($this->user_pass)){
			$cheks = 'SVP Entre le Mot D\'pass';
		}elseif(empty($this->fname)){
			$cheks = 'SVP Entre votr nom';
		}elseif($this->checkName() === FALSE){
			$cheks = 'ce Email existe déjà';
		}elseif(empty($this->lname)){
			$cheks = 'SVP Entre votr Prenom';
		}elseif(empty($this->date_birth)){
			$cheks = 'SVP Selectione une Date';
		}elseif(empty($this->adress)){
			$cheks = 'SVP Entre votr Adress';
		}else{
			$cheks = TRUE;
		}
		return $cheks;
	}

	/* Select One Client */
	public function selectClient($id){
		$my_raquest = ' WHERE user_id = ' . $id . '';
		$this->query('*','users',$my_raquest);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

}