<?php
class Client extends MysqliConnect {

    /*****************************************************************************************************************************
    **************************************************** start insert client *****************************************************
    *****************************************************************************************************************************/
	private $email, $user_pass, $phone_num, $fname, $lname, $date_birth, $adress;

	public function setClientInfo($email, $user_pass, $phone_num, $fname, $lname, $date_birth, $adress) {
		$this->email    	= filter_var($email, FILTER_SANITIZE_EMAIL);
		$this->user_pass    = filter_var($user_pass, FILTER_SANITIZE_STRING);
		$this->phone_num    = filter_var($phone_num, FILTER_SANITIZE_NUMBER_INT);
		$this->fname   	 	= filter_var($fname, FILTER_SANITIZE_STRING);
		$this->lname    	= filter_var($lname, FILTER_SANITIZE_STRING);
		$this->date_birth   = $date_birth;
		$this->adress    	= filter_var($adress, FILTER_SANITIZE_STRING);
		$this->md5    		= md5(sha1($this->user_pass));
	}

	/* Check if inputs Are Empty */
	private function checkInputs(){
		if(empty($this->email)){
			$cheks['status'] = 0;
			$cheks['msg'] = 'SVP Entre votr Email';
		}elseif(empty($this->phone_num)){
			$cheks['status'] = 0;
			$cheks['msg'] = 'SVP Entre votr numero d\'telephone';
		}elseif(empty($this->user_pass)){
			$cheks['status'] = 0;
			$cheks['msg'] = 'SVP Entre le Mot D\'pass';
		}elseif(empty($this->fname)){
			$cheks['status'] = 0;
			$cheks['msg'] = 'SVP Entre votr nom';
		}elseif($this->checkName() === FALSE){
			$cheks['status'] = 0;
			$cheks['msg'] = 'ce Email existe déjà';
		}elseif(empty($this->lname)){
			$cheks['status'] = 0;
			$cheks['msg'] = 'SVP Entre votr Prenom';
		}elseif(empty($this->date_birth)){
			$cheks['status'] = 0;
			$cheks['msg'] = 'SVP Selectione une Date';
		}elseif(empty($this->adress)){
			$cheks['status'] = 0;
			$cheks['msg'] = 'SVP Entre votr Adress';
		}else{
			$cheks['status'] = 1;
		}
		return $cheks;
	}

	/* Check if Name exist */
	private function checkName(){
        $this->query('user_id', "users", "WHERE `email` = '$this->email'");
        $this->execute();
        if($this->rowCount() == 0){
            return TRUE;
        }else {
        	return FALSE;
        }
    }

	/* Insert New Admin */
	private function insertClient(){
		$info = "'$this->email', '$this->md5', '$this->phone_num', '$this->fname', '$this->lname', '$this->date_birth', '$this->adress', now()";
		$this->insert('users','`email`, `user_pass`, `phone_num`, `fname`, `lname`, `date_birth`, `adress`, `date_of_join`', $info);
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = $this->fname.' a été ajouté comme Client';
 		}else{
			$result['status'] = 0;
			$result['msg'] = 'Erreur, essayez plus tard';
		}
		return $result;
	}

    public function addNewClient(){
    	$result = $this->checkInputs();
    	if($result['status'] == 1){
    		$result = $this->insertClient();
    	}
    	return $result; 
    }

	/***************************************************************************************************************************
	*************************************************** search purchase functions **********************************************
	***************************************************************************************************************************/

	public function searchclient($target, $key){
		$column = array('email', 'fname', 'phone_num', 'adress');
		$col = $key > sizeof($column) || empty($key) ? 'email' : $column[$key];
		$result = $this->findElement('users', $col, $target);
		if($result['status'] == 0){
			$result['msg'] = 'Il n\'y a aucun client avec ces spécifications';
		}
		return $result;
	}

    /*****************************************************************************************************************************
    **************************************************** start select client *****************************************************
    *****************************************************************************************************************************/

	/* Select All Client */
	public function selectClients($others = null){
		$this->query('*','users',$others);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* Select One Client */
	public function selectClient($id){
		$my_raquest = ' WHERE user_id = ' . $id . '';
		$this->query('*','users',$my_raquest);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

	/* Select One Client */
	public function signalClient($id){
		$signal_info = "`status` = '2'";
		$this->update("users", $signal_info , "user_id", $id);
		if($this->execute()){
			return TRUE;
		}else{
			return FALSE;
		}
	}

	public function getStatistique($date){
		$condition = " WHERE date_of_join > '$date'";
		$clients = $this->selectClients($condition);
		$respons['all'] = sizeof($clients);
		$respons['active'] = 0;
		$respons['sleep'] = 0;
		foreach ($clients as $client) {
			if($client['num_orders'] > 0){
				$respons['active'] += 1;
			}elseif($client['num_orders'] == 0){
				$respons['sleep'] += 1;
			}
		}
		$other = " WHERE visit_date > '$date'";
		$this->query('*', 'visiturs', $other);
		$this->execute();
		$respons['visiturs'] = $this->rowCount();
		return $respons;
	}

}