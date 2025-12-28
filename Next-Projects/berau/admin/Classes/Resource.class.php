<?php
class Resource extends MysqliConnect {	

	/*************************************Mobilier Source**************************************/

	/* Set Add New Client Inputs */
	public function setMobilSourceInfo($full_name, $action, $fath_cat, $number, $adresse, $category, $type, $model, $capacitie, $num_seats, $year, $time, $poid = null){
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

	public function VlidatSource(){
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
		$source_val = "'{$name}', '{$adress}', '{$numb}', '{$action}', '{$father}', now()";
		$this->insert('resource','`full_name`, `adresse`, `number`, `action`, `cat`, `insc_date`', $source_val);
		if($this->execute()){			
			$source_id = $this->lastId();
			if($this->insertMobCom($source_id, $i) == 0){
				return 0;
			}else{
				return 1;
			}
		}else{
			return 2;
		}
	}

	/* Insert Command */
	private function insertMobCom($source_id, $i){
		/* Convert Arrays To Strings */
		$categ 	= $this->category[$i];
		$type 	= $this->type[$i];
		$model 	= $this->model[$i];
		$capa 	= $this->capacitie[$i];
		$seats 	= $this->num_seats[$i];
		$years 	= $this->year[$i];

		/* Insert Command Info */
		$mat_val = "'{$categ}', '{$source_id}', '{$type}', '{$model}', '{$capa}', '{$seats}', '{$years}'";
		$this->insert('materiel', '`cat_id`, `res_id`, `type`, `model`, `capacitie`, `num_seats`, `year`', $mat_val);
		if($this->execute()){
			return 0;
		}else{
			return 1;
		}
		
	}


/*************************************Imobilier Command**************************************/

	/* Set Imobilier Client Inputs */
	public function setIMobilSourceInfo($full_name, $action, $fath_cat, $number, $adresse, $category, $surface, $chambr, $dure, $time){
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

	public function VlidatImoSource(){
		for ($i= 0; $i < $this->time; $i++) {
			if($this->checkImoInputs($i) == 0){
				$this->insertImoSource($i);
			}else{
				return 2;
			}
		}
		return 0;
	}

	/* Check if inputs Are Empty */
	private function checkImoInputs($i){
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
	private function insertImoSource($i){
		/* Convert Arrays To Strings */
		$name 	= $this->full_name[$i];
		$adress = $this->adresse[$i];
		$father = $this->fath_cat;
		$action = $this->action[$i];
		$numb 	= $this->number[$i];

		/* Insert Client Info To Client Table */
		$source_val = "'{$name}', '{$adress}', '{$numb}', '{$action}', '{$father}', now()";
		$this->insert('resource','`full_name`, `adresse`, `number`, `action`, `cat`, `insc_date`', $source_val);
		if($this->execute()){			
			$source_id = $this->lastId();
			if($this->insertImoCom($source_id, $i) == 0){
				return 0;
			}else{
				return 1;
			}
		}else{
			return 2;
		}
	}

	/* Insert Imobil */
	private function insertImoCom($source_id, $i){

		/* Convert Arrays To Strings */
		$categ 	= $this->category[$i];
		$surfac = $this->surface[$i];
		$chmbr 	= $this->chambr[$i];
		$dure 	= $this->dure[$i];

		/* Insert imobilier Info */

		$imo_val = "'{$categ}', '{$source_id}', '{$surfac}', '{$chmbr}', '{$dure}'";
		$this->insert('imobilier', '`cat_id`, `src_id`, `surface`, `chamber`, `dure`', $imo_val);
		if($this->execute()){
			return 0;
		}else{
			return 1;
		}
		
	}

	/* Select All Resource */
	public function selectResources($others = null){
		$this->query('*','resource',$others);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* Select All Resource */
	public function selectResource($others = null){
		$this->query('*','resource',$others);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

	/* Select Resource Materiel Or Imobilier */
	public function selectResourcesMateriel($table, $others = null){
		$this->query('*',$table ,$others);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* Select one Resource Materiel Or Imobilier */
	public function selectResourcesMat($table, $others = null){
		$this->query('*',$table ,$others);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

}