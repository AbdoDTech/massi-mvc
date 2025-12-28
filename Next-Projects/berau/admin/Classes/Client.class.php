<?php
class Client extends MysqliConnect {

	/*************************************Mobilier Client**************************************/

	/* Set Add New Client Inputs */
	public function setMobilInfo($full_name, $action, $fath_cat, $number, $adresse, $category, $type, $model, $capacitie, $num_seats, $year, $time, $poid = null){
		$this->full_name = $full_name;
		$this->action 	 = $action;
		$this->fath_cat  = $fath_cat;
		$this->number 	 = $number;
		$this->adresse 	 = $adresse;
		$this->category  = $category;
		$this->type 	 = $type;
		$this->model 	 = $model;
		$this->capacitie = $capacitie;
		$this->num_seats = $num_seats;
		$this->year 	 = $year;
		$this->time 	 = $time;
		$this->poid 	 = $poid;
	}

	public function VlidatClient(){
		for ($i= 0; $i < $this->time; $i++) { 
			if($this->checkMobInputs($i) == 0){
				$this->insertMobSearch($i);
			}else{
				return 2;
			}
		}
		return 0;
	}

	/* Check if inputs Are Empty */
	private function checkMobInputs($i){
		if(empty($this->full_name[$i])){
			return 1;
		}elseif(empty($this->action[$i])){
			return 2;
		}elseif(empty($this->number[$i])){
			return 3;
		}elseif(empty($this->adresse[$i])){
			return 4 ;
		}elseif(empty($this->category[$i])){
			return 5 ;
		}elseif(empty($this->type[$i])){
			return 6;
		}elseif(empty($this->model[$i])){
			return 7;
		}else{
			return 0;
		}
	}

	/* Insert Mobil Source */
	private function insertMobSearch($i){
		/* Convert Arrays To Strings */
		$name 	= $this->full_name[$i];
		$adress = $this->adresse[$i];
		$father = $this->fath_cat;
		$action = $this->action[$i];
		$numb 	= $this->number[$i];

		/* Insert Client Info To Client Table */
		$client_val = "'{$name}', '{$adress}', '{$father}', '{$action}', '{$numb}', now()";
		$this->insert('client','`full_name`, `adresse`, `cat`, `action`, `number`, `insc_date`', $client_val);
		if($this->execute()){			
			$client_id = $this->lastId();
			if($this->insertMobCom($client_id, $i) == 0){
				return 0;
			}else{
				return 1;
			}
		}else{
			return 2;
		}
	}

	/* Insert Command */
	private function insertMobCom($client_id, $i){
		/* Convert Arrays To Strings */
		$categ 	= $this->category[$i];
		$type 	= $this->type[$i];
		$model 	= $this->model[$i];
		$capa 	= $this->capacitie[$i];
		$seats 	= $this->num_seats[$i];
		$years 	= $this->year[$i];

		/* Insert Command Info */
		$mat_val = "'{$client_id}', '{$categ}', '{$type}', '{$model}', '{$capa}', '{$seats}', '{$years}'";
		$this->insert('command', '`client_id`, `cat_id`, `type`, `model`, `capacitie`, `num_seats`, `year`', $mat_val);
		if($this->execute()){
			return 0;
		}else{
			return 1;
		}
		
	}


/*************************************Imobilier Command**************************************/

	/* Set Imobilier Client Inputs */
	public function setIMobilClientInfo($full_name, $action, $fath_cat, $number, $adresse, $category, $surface, $chambr, $dure, $time){
		$this->full_name = $full_name; 
		$this->action 	 = $action;  
		$this->fath_cat  = $fath_cat;
		$this->number 	 = $number;
		$this->adresse 	 = $adresse; 
		$this->category  = $category; 
		$this->surface 	 = $surface; 
		$this->chambr 	 = $chambr;
		$this->time 	 = $time;
		$this->dure 	 = $dure;
	}

	public function VlidatImoClient(){
		for ($i= 0; $i < $this->time; $i++) {
			if($this->checkImoComInputs($i) == 0){
				$this->insertImoClient($i);
			}else{
				return 2;
			}
		}
		return 0;
	}

	/* Check if inputs Are Empty */
	private function checkImoComInputs($i){
		if(empty($this->full_name[$i])){
			return 1;
		}elseif(empty($this->action[$i])){
			return 2;
		}elseif(empty($this->number[$i])){
			return 3;
		}elseif(empty($this->adresse[$i])){
			return 4 ;
		}elseif(empty($this->category[$i])){
			return 5 ;
		}elseif(empty($this->surface[$i])){
			return 6;
		}else{
			return 0;
		}
	}

	/* Insert IMobil Source */
	private function insertImoClient($i){
		/* Convert Arrays To Strings */
		$name 	= $this->full_name[$i];
		$adress = $this->adresse[$i];
		$father = $this->fath_cat;
		$action = $this->action[$i];
		$numb 	= $this->number[$i];

		/* Insert Client Info To Client Table */
		$client_val = "'{$name}', '{$adress}', '{$father}', '{$action}', '{$numb}', now()";
		$this->insert('client','`full_name`, `adresse`, `cat`, `action`, `number`, `insc_date`', $client_val);
		if($this->execute()){			
			$client_id = $this->lastId();
			if($this->insertImoCom($client_id, $i) == 0){
				return 0;
			}else{
				return 1;
			}
		}else{
			return 2;
		}
	}

	/* Insert Imobil */
	private function insertImoCom($client_id, $i){

		/* Convert Arrays To Strings */
		$categ 	= $this->category[$i];
		$surfac = $this->surface[$i];
		$chmbr 	= $this->chambr[$i];
		$dure 	= $this->dure[$i];

		/* Insert Command Info */

		$imo_val = "'{$client_id}', '{$categ}', '{$surfac}', '{$chmbr}', '{$dure}'";
		$this->insert('imo_command', '`client_id`, `cat_id`, `surface`, `chambr`, `dure`', $imo_val);
		if($this->execute()){
			return 0;
		}else{
			return 1;
		}
		
	}

/*************************************End Imobilier Command**************************************/

	/* Select All Client */
	public function selectclients($others = null){
		$this->query('*','client',$others);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* Select One Client */
	public function selectclient($others = null){
		$this->query('*','client',$others);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

	/* Select Client Command Imo or Mob */
	public function selectClientNeeds($id, $table, $other = null){
		
		$this->query('*', $table, "WHERE client_id = '{$id}'");

		if($this->execute()){
			$comma = $this->fetch();
			return $comma;
		}else{
			return null;
		}
	}

	/* Select Client Command For Resource */
	public function selectClientMat($table, $condition) {
		$this->query('*', $table, $condition);
		$this->execute();
		$ret = $this->fetchAll();
		return $ret;
	}
}