<?php
class Messages extends MysqliConnect {
	private $sendTo, $subject, $msg, $headers;

	public function setMessageInfo($sendTo, $subject, $msg){
		$this->sendTo 	= filter_var($sendTo, FILTER_SANITIZE_EMAIL);
		$this->subject 	= filter_var($subject, FILTER_SANITIZE_STRING);
		$this->msg 		= filter_var($msg, FILTER_SANITIZE_STRING);
		$this->headers  = 'From: delycours@gmail.com\r\n';
	}

	private function checkInputs(){
		if(empty($this->sendTo) || filter_var($this->sendTo, FILTER_VALIDATE_EMAIL) == FALSE){
			$result['status'] = 0;
			$result['msg'] = 'Veuillez vérifier votre e-mail';
		}elseif(empty($this->subject) || strlen($this->subject) < 6){
			$result['status'] = 0;
			$result['msg'] = 'Le sujets doit contenir au moins 6 caractères';
		}elseif(empty($this->msg) || strlen($this->msg) < 50){
			$result['status'] = 0;
			$result['msg'] = 'Le message doit contenir au moins 50 caractères';
		}else{
			$result['status'] = 1;
		}
		return $result;
	}

	private function insertMessage(){
		$admin = $_SESSION['admin']['name'];
		$col = "`subject`, `content`, `type`, `status`, `recieve_date`, `email`, `name`";
		$val = "'$this->subject', '$this->msg', 'sent', 'aproved', now(), '$this->sendTo', '$admin'";
		$this->insert('messages',$col, $val);
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = 'Le message a été envoyé';
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a ete échoué';
		}
		return $result;
	}

	public function sendMessage(){
		$result = $this->checkInputs();
		if($result['status'] == 1){
			mail($this->sendTo, $this->subject, $this->msg, $this->headers);
			$result = $this->insertMessage();
		}
		return $result;
	}

	/* select messages */
	public function selectMessages($condition = null, $length = null){
		$length = $length == null ? 98 : $length;
		$this->query('*', 'messages', $condition);
		$this->execute();
		$message = $this->fetchAll();
		$result = array();
		foreach($message as $msg){
			$info['id'] = $msg['msg_id'];
			$info['email'] = $msg['email'];
			$info['name'] = $msg['name'];
			$info['subject'] = $msg['subject'];
			$info['content'] = strlen($msg['content']) > $length ? substr($msg['content'],0,$length).'...' : $msg['content'];
			$info['status'] = $msg['status'];
			$info['type'] = $msg['type'];
			$info['date'] = date('Y-m-d', strtotime($msg['recieve_date']));
			$info['follow'] = $msg['follow'];
			array_push($result, $info);
		}
		return $result;
	}

	public function selectMessage($id){
		$condition = " WHERE msg_id = '$id'";
		$this->query('*', 'messages', $condition);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

	private function updateMessage($info, $id){
		$this->update("messages", $info , "msg_id", $id);
		if($this->execute()){
			$result = 1;
		}else{
			$result = 0;
		}
		return $result;
	}

	public function editMessage($id, $action){
		if($action == 'follow'){
			$info = "follow = 1";
			$result['action'] = 'follow';
		}elseif($action == 'unfollow'){
			$info = "follow = 0";
			$result['action'] = 'unfollow';
		}elseif($action == 'done'){
			$info = "status = 'aproved'";
			$result['action'] = 'aprove';
		}
		$result['status'] = $this->updateMessage($info, $id);
		return $result;
	}

	public function getStatistique($date){
		$condition = " WHERE recieve_date > '$date'";
		$messages = $this->selectMessages($condition);
		$respons['all'] = sizeof($messages);
		$respons['new'] = 0;
		$respons['old'] = 0;
		$respons['review'] = 0;
		foreach($messages as $message){
			if($message['status'] == 'aproved'){
				$respons['old'] += 1;
			}elseif($message['status'] == 'new'){
				$respons['new'] += 1;
			}
			if($message['type'] == 'review'){
				$respons['review'] += 1;
			}
		}
		return $respons;
	}

	public function makeMessagesAsReas($messages){
		foreach($messages as $msg){
			$info = "`seen` = 1";
			$id = $msg['id'];
			$this->updateMessage($info, $id);
		}
	}
}