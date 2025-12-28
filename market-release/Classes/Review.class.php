<?php

class Review extends MysqliConnect {
	private $name, $email, $title, $message;

	public function setMsgInfo($name, $email, $title, $message) {
		$this->name    		= $name;
		$this->email  		= $email;
		$this->title    	= $title;
		$this->message    	= $message;
	}	

	/* Check if inputs Are Empty */
	private function checkMsgInputs(){
		if(empty($this->name)){
			$cheks['msg'] = 'SVP Entre Votre Nom et Prenom';
			$cheks['status'] = 0;
		}elseif(empty($this->email)){
			$cheks['msg'] = 'SVP Entre la Email';
			$cheks['status'] = 0;
		}elseif(empty($this->title)){
			$cheks['msg'] = 'SVP Entre un Titre';
			$cheks['status'] = 0;
		}elseif(empty($this->message)){
			$cheks['msg'] = 'SVP Entre Votre Message';
			$cheks['status'] = 0;
		}else{
			$cheks['status'] = 1;
		}
		return $cheks;
	}

	private function saveMessage(){
		$data = "'$this->title', '$this->message', 'review', 'new', now(), '$this->email', '$this->name'";
		$colm = '`subject`, `content`, `type`, `status`, `recieve_date`, `email`, `name`';
		$this->insert('messages', $colm, $data);
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = 'Votre Message A été Envoyé Merci De Nous Avoir Contactés';
		}else{
			$result['status'] = 0;
			$result['msg'] = 'Votre Message n\'a pas été envoyé, essayez dans un instant';
		}
		return $result;
	}

	public function insertMsg(){
		$result = $this->checkMsgInputs();
		if($result['status'] == 1){
			$result = $this->saveMessage();
		}
		return $result;
	}

	/* Select All Reviews */
	public function selectReviews($others = null){
		$this->query('*','messages',$others);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

}	