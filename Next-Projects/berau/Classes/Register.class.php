<?php
class Register extends MysqliConnect{
	private $full_name, $action, $fath_cat, $number, $insc_date, $adresse, $category, $type, $model, $capacitie, $num_seats, $year, $poid, $surface, $chambr, $contrat, $dure;

/*************************************mobilier Offer**************************************/

	/* Set Inputs */
	public function setMobilOffreInfo($full_name, $action, $fath_cat, $number, $adresse, $category, $type, $model, $capacitie, $num_seats, $year, $poid = null){
		$this->full_name = filter_var($full_name, FILTER_SANITIZE_STRING); 
		$this->action 	 = (int)$action;  
		$this->fath_cat  = (int)$fath_cat;
		$this->number 	 = (int)$number;
		$this->adresse 	 = filter_var($adresse, FILTER_SANITIZE_STRING); 
		$this->category  = filter_var($category, FILTER_SANITIZE_NUMBER_INT); 
		$this->type 	 = filter_var($type, FILTER_SANITIZE_STRING); 
		$this->model 	 = filter_var($model, FILTER_SANITIZE_STRING); 
		$this->capacitie = filter_var($capacitie, FILTER_SANITIZE_NUMBER_INT); 
		$this->num_seats = filter_var($num_seats, FILTER_SANITIZE_NUMBER_INT); 
		$this->year 	 = filter_var($year, FILTER_SANITIZE_NUMBER_INT); 
		$this->poid 	 = filter_var($poid, FILTER_SANITIZE_NUMBER_INT);
	}

	/* Insert Mobil Source */
	private function insertOffre(){
		$source_val = "'$this->full_name', '$this->adresse', '$this->number', '$this->action', '$this->fath_cat', now()";
		$this->insert('resource','`full_name`, `adresse`, `number`, `action`, `cat`, `insc_date`', $source_val);
		if($this->execute()){			
			$sourc_id = $this->lastId();
			if($this->insertMat($sourc_id) == 0){
				return 0;
			}else{
				return 1;
			}
		}else{
			return 2;
		}
	}

	/* Insert Material */
	private function insertMat($sourc_id){
		$mat_val = "'$this->category', '{$sourc_id}', '$this->type', '$this->model', '$this->capacitie', '$this->num_seats', '$this->year', '$this->poid'";
		$this->insert('materiel', '`cat_id`, `res_id`, `type`, `model`, `capacitie`, `num_seats`, `year`, `weight`', $mat_val);
		if($this->execute()){
			return 0;
		}else{
			return 1;
		}
		
	}

	/* Check if inputs Are Empty */
	private function checkInputs(){
		if(empty($this->full_name)){
			return 1;
		}elseif(empty($this->action)){
			return 2;
		}elseif(empty($this->number)){
			return 3;
		}elseif(empty($this->adresse)){
			return 4 ;
		}elseif(empty($this->category)){
			return 5 ;
		}elseif(empty($this->type)){
			return 6;
		}elseif(empty($this->model)){
			return 7;
		}elseif(empty($this->capacitie)){
			return 8;
		}elseif(empty($this->year)){
			return 9;
		}else{
			return 0;
		}
	}

	public function VlidatMobilOffer(){

		if($this->checkInputs() == 0){
			if($this->insertOffre() == 0){
				return 0;
			}else{
				return 1;
			}
		}else{
			return 2;
		}

	}

/*************************************Imobilier Offer**************************************/

	/* Set Inputs */
	public function setIMobilOffreInfo($full_name, $action, $fath_cat, $number, $adresse, $category, $surface, $chambr, $dure, $contrat = null){
		$this->full_name = filter_var($full_name, FILTER_SANITIZE_STRING); 
		$this->action 	 = (int)$action;  
		$this->fath_cat  = (int)$fath_cat;
		$this->number 	 = (int)$number;
		$this->adresse 	 = filter_var($adresse, FILTER_SANITIZE_STRING); 
		$this->category  = filter_var($category, FILTER_SANITIZE_NUMBER_INT); 
		$this->surface 	 = filter_var($surface, FILTER_SANITIZE_NUMBER_INT); 
		$this->chambr 	 = filter_var($chambr, FILTER_SANITIZE_NUMBER_INT); 
		$this->contrat 	 = filter_var($contrat, FILTER_SANITIZE_NUMBER_INT); 
		$this->dure 	 = filter_var($dure, FILTER_SANITIZE_NUMBER_INT);
	}

	/* Check if inputs Are Empty */
	private function checkImobilInputs(){
		if(empty($this->full_name)){
			return 1;
		}elseif(empty($this->action)){
			return 2;
		}elseif(empty($this->number)){
			return 3;
		}elseif(empty($this->adresse)){
			return 4 ;
		}elseif(empty($this->category)){
			return 5 ;
		}elseif(empty($this->surface)){
			return 6;
		}elseif(empty($this->contrat)){
			return 7;
		}else{
			return 0;
		}
	}

	/* Insert Imobil */
	private function insertImobil($src_id){
		$imo_val = "'$this->category', '{$src_id}', '$this->surface', '$this->chambr', '$this->contrat', '$this->dure'";
		$this->insert('imobilier', '`cat_id`, `src_id`, `surface`, `chamber`, `contrat`, `dure`', $imo_val);
		if($this->execute()){
			return 0;
		}else{
			return 1;
		}
		
	}

	/* Insert IMobil Source */
	private function insertImobilOffre(){
		$srce_val = "'$this->full_name', '$this->adresse', '$this->number', '$this->action', '$this->fath_cat', now()";
		$this->insert('resource','`full_name`, `adresse`, `number`, `action`, `cat`, `insc_date`', $srce_val);
		if($this->execute()){			
			$src_id = $this->lastId();
			if($this->insertImobil($src_id) == 0){
				return 0;
			}else{
				return 1;
			}
		}else{
			return 2;
		}
	}

	public function VlidatImobilOffer(){

		if($this->checkImobilInputs() == 0){
			if($this->insertImobilOffre() == 0){
				return 0;
			}else{
				return 1;
			}
		}else{
			$numb = $this->checkImobilInputs();
			return $numb;
		}

	}

/*************************************mobilier Command**************************************/
	
	public function VlidatComand(){

		if($this->checkMobInputs() == 0){
			if($this->insertMobSearch() == 0){
				return 0;
			}else{
				return 1;
			}
		}else{
			return 2;
		}

	}

	/* Check if inputs Are Empty */
	private function checkMobInputs(){
		if(empty($this->full_name)){
			return 1;
		}elseif(empty($this->action)){
			return 2;
		}elseif(empty($this->number)){
			return 3;
		}elseif(empty($this->adresse)){
			return 4 ;
		}elseif(empty($this->category)){
			return 5 ;
		}elseif(empty($this->type)){
			return 6;
		}elseif(empty($this->model)){
			return 7;
		}elseif(empty($this->capacitie)){
			return 8;
		}elseif(empty($this->year)){
			return 9;
		}else{
			return 0;
		}
	}

	/* Insert Mobil Source */
	private function insertMobSearch(){
		$client_val = "'$this->full_name', '$this->adresse', '$this->fath_cat', '$this->action', '$this->number', now()";
		$this->insert('client','`full_name`, `adresse`, `cat`, `action`, `number`, `insc_date`', $client_val);
		if($this->execute()){			
			$client_id = $this->lastId();
			if($this->insertMobCom($client_id) == 0){
				return 0;
			}else{
				return 1;
			}
		}else{
			return 2;
		}
	}

	/* Insert Material */
	private function insertMobCom($client_id){
		$mat_val = "'{$client_id}', '$this->category', '$this->type', '$this->model', '$this->capacitie', '$this->num_seats', '$this->year'";
		$this->insert('command', '`client_id`, `cat_id`, `type`, `model`, `capacitie`, `num_seats`, `year`', $mat_val);
		if($this->execute()){
			return 0;
		}else{
			return 1;
		}
		
	}	

/*************************************Imobilier Command**************************************/
	
	public function VlidatImoCom(){

		if($this->checkImoComInputs() == 0){
			if($this->insertImoClient() == 0){
				return 0;
			}else{
				return 1;
			}
		}else{
			return 2;
		}

	}

	/* Check if inputs Are Empty */
	private function checkImoComInputs(){
		if(empty($this->full_name)){
			return 1;
		}elseif(empty($this->action)){
			return 2;
		}elseif(empty($this->number)){
			return 3;
		}elseif(empty($this->adresse)){
			return 4 ;
		}elseif(empty($this->category)){
			return 5 ;
		}elseif(empty($this->surface)){
			return 6;
		}else{
			return 0;
		}
	}

	/* Insert IMobil Source */
	private function insertImoClient(){
		$client_val = "'$this->full_name', '$this->adresse', '$this->fath_cat', '$this->action', '$this->number', now()";
		$this->insert('client','`full_name`, `adresse`, `cat`, `action`, `number`, `insc_date`', $client_val);
		if($this->execute()){			
			$client_id = $this->lastId();
			if($this->insertImoCom($client_id) == 0){
				return 0;
			}else{
				return 1;
			}
		}else{
			return 2;
		}
	}

	/* Insert Imobil */
	private function insertImoCom($client_id){
		$imo_val = "'{$client_id}', '$this->category', '$this->surface', '$this->chambr', '$this->dure'";
		$this->insert('imo_command', '`client_id`, `cat_id`, `surface`, `chambr`, `dure`', $imo_val);
		if($this->execute()){
			return 0;
		}else{
			return 1;
		}
		
	}

}