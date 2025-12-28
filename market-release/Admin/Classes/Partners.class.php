<?php

class Partners extends MysqliConnect {

	/***************************************************************************************************************************
	******************************************************** insert new partner ************************************************
	***************************************************************************************************************************/

	private $name, $desc, $brand, $level, $duration, $image, $oldpic;

	public function setPartnerInfo($name, $desc, $brand, $level, $duration, $image, $oldpic = null){
		$this->name    		= filter_var($name, FILTER_SANITIZE_STRING);
		$this->desc  		= filter_var($desc, FILTER_SANITIZE_STRING);
		$this->brand    	= filter_var($brand, FILTER_SANITIZE_STRING);
		$this->level   	 	= filter_var($level, FILTER_SANITIZE_NUMBER_INT);
		$this->duration   	= filter_var($duration, FILTER_SANITIZE_NUMBER_INT);
		$this->image  		= $image;
		$this->oldpic  		= $oldpic;
	}

	/* Check if inputs Are Empty */
	private function checkInputs($id){
		$dure = $this->checkPlace($id);
		if(empty($this->name)){
			$cheks['msg'] = 'SVP Entre le Nom de partenair';
			$cheks['status'] = 0;
		}elseif(empty($this->desc)){
			$cheks['msg'] = 'SVP Entre la Description';
			$cheks['status'] = 0;
		}elseif(empty($this->brand)){
			$cheks['msg'] = 'cette description appartient à un produit existant';
			$cheks['status'] = 0;
		}elseif(empty($this->level) || $this->level == 0){
			$cheks['msg'] = 'SVP choisissez le niveau de partenair';
			$cheks['status'] = 0;
		}elseif(empty($this->image['name'])){
			$cheks['msg'] = 'SVP choisissez le logo de partenair';
			$cheks['status'] = 2;
		}elseif($this->duration > 0 && $dure == FALSE){
			$cheks['msg'] = 'Vous ne pouvez pas publier plus de 12 partenair';
			$cheks['status'] = 2;
		}else{
			$cheks['status'] = 1;
		}
		return $cheks;
	}

	private function checkPlace($id){
		$condition = "WHERE duration > now() AND partner_id != '$id'";
		$count = $this->selectPartners($condition);
		$result = sizeof($count) >= 12 ? FALSE : TRUE;
		return $result;
	}

	/* Insert New Admin */
	private function insertPartner(){
		$imageClass = new Image();
		$result = $imageClass->addImage($this->image, 'partners');
		if($result['status'] == 1){
			$counter = empty($this->duration) ? time() : time() + (2592000 * $this->duration);
			$dure = date('Y-m-d', $counter);
			$val = "'$this->name', '$this->desc', '$this->brand', '{$result['name']}', '$this->level', now(), '$dure'";
			$col = '`partner_name`, `partner_desc`, `partner_brand`, `partner_logo`, `partner_level`, `add_date`, `duration`';
			$this->insert('partners',$col, $val);
			if($this->execute()){
				$result['status'] = 1;
				$result['msg'] = 'le partnair a été ajouté';
			}else{
				$result['status'] = 0;
				$result['msg'] = 'dsl l\'opération a ete échoué';
			}
		}
		return $result;
	}

	public function addNewPartner(){
		$result = $this->checkInputs(0);
		if($result['status'] == 1){
			$result = $this->insertPartner();
		}
		return $result;
	}

	/***************************************************************************************************************************
	******************************************************** update old product ************************************************
	***************************************************************************************************************************/

	private function dealWithPic(){
		if(unlink('../uplaod/partners/'.$this->oldpic)){
			$imageClass = new Image();
			$result = $imageClass->addImage($this->image, 'partners');
		}else {
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a ete échoué';
		}
		return $result;
	}

	private function updatPartner($id, $image, $start){
		$duration = ($this->duration * 2592000) + strtotime($start);
		$dure = date('Y-m-d', $duration);
		$info = "`partner_name` = '$this->name', 
						`partner_desc` = '$this->desc', 
						`partner_brand` = '$this->brand', 
						`partner_level` = '$this->level',
						`duration` = '$dure',
						`partner_logo` = '$image'";

		$this->update("partners", $info , "partner_id", $id);
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = 'le partenair a été modifie';
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a ete échoué';
		}
		return $result;
	}

	public function editPartnerInfo($id, $start){
		$result = $this->checkInputs($id);
		if($result['status'] == 1){
			$result = $this->dealWithPic();
			if($result['status'] == 1){
				$image = $result['name'];
				$result = $this->updatPartner($id, $image, $start);
			}
		}elseif($result['status'] == 2){
			$image = $this->oldpic;
			$result = $this->updatPartner($id, $image, $start);
		}
		return $result;
	}

	/***************************************************************************************************************************
	*************************************************** search partner functions ***********************************************
	***************************************************************************************************************************/

	public function searchPartner($target, $key){
		$col = array('partner_name', 'partner_desc', 'partner_brand');
		$column = $key >= sizeof($col) ? 'partner_name' : $col[$key];
		$result = $this->findElement('partners', $column, $target);
		if($result['status'] == 0){
			$result['msg'] = 'Il n\'y a aucun partenair avec ces spécifications';
		}
		return $result;
	}

	/***************************************************************************************************************************
	************************************************** global partners functions ***********************************************
	***************************************************************************************************************************/

	/* Select All partners */
	public function selectPartners($others = null){
		$this->query('*','partners',$others);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* Select partner */
	public function selectPartner($id){
		$condition = "WHERE partner_id = '$id'";
		$this->query('*','partners',$condition);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

	public function stopShow($id){
		$info = "`duration` = now()";
		$this->update("partners", $info , "partner_id", $id);
		if($this->execute()){
			$result['status'] = 1;
			$result['id'] = $id;
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a ete échoué';
		}
		return $result;
	}
}