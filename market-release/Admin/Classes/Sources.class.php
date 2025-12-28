<?php
class Sources extends MysqliConnect {

    /*****************************************************************************************************************************
    **************************************************** start insert source *****************************************************
    *****************************************************************************************************************************/
	private $name, $phone, $cat, $brand;

	public function setsourceinfo($name, $phone, $cat, $brand) {
		$this->name    		= filter_var($name, FILTER_SANITIZE_STRING);
		$this->phone    	= filter_var($phone, FILTER_SANITIZE_NUMBER_INT);
		$this->cat    		= filter_var($cat, FILTER_SANITIZE_STRING);
		$this->brand    	= filter_var($brand, FILTER_SANITIZE_STRING);
	}	

	/* Check if inputs Are Empty */
	private function checkInputs(){
		if(empty($this->name)){
			$cheks['msg'] = 'SVP Entre le Nom de Fournisseur';
			$cheks['status'] = 0;
		}elseif(empty($this->phone)){
			$cheks['msg'] = 'SVP Entre le Nuemro De Telephone';
			$cheks['status'] = 0;
		}elseif(empty($this->cat)){
			$cheks['msg'] = 'SVP Selectoiner Une Catégorie';
			$cheks['status'] = 0;
		}else{
			$cheks['status'] = 1;
			if(empty($this->brand)){
				$this->brand = 'inconnu';
			}
		}
		return $cheks;
	}

	/* Insert New Admin */
	private function insertsource(){
		$source_info = "'$this->name', '$this->phone', '0', '$this->cat', '$this->brand'";
		$this->insert('sources','`source_name`, `phone`, `depts`, `category`, `brand`', $source_info);
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = $this->name.' a été ajouté.';
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a ete échoué';
		}
		return $result;
	}

    public function addNewsource(){
    	$result = $this->checkInputs();
    	if($result['status'] == 1){
    		$result = $this->insertsource();
    	}
    	return $result;
    }

	/***************************************************************************************************************************
	*************************************************** update old source ******************************************************
	***************************************************************************************************************************/

	private function updateSource($id){
		$info = "`source_name` = '$this->name', `phone` = '$this->phone', `category` = '$this->cat', `brand` = '$this->brand'";
		$this->update("sources", $info , "source_id", $id);
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = $this->name.' a été modifie.';
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a ete échoué';
		}
		return $result;
	}

	public function editSource($id){
		$result = $this->checkInputs();
		if($result['status'] == 1){
			$result = $this->updateSource($id);
		}
		return $result;
	}

	/***************************************************************************************************************************
	*************************************************** search sources functions ***********************************************
	***************************************************************************************************************************/

	public function searchSources($target, $key){
		$col = array('source_name', 'phone', 'category', 'brand');
		$column = $key >= sizeof($col) ? 'source_name' : $col[$key];
		$result = $this->findElement('sources', $column, $target);
		if($result['status'] == 0){
			$result['msg'] = 'Il n\'y a aucun Fournisseur avec ces spécifications';
		}
		return $result;
	}

	/***************************************************************************************************************************
	*************************************************** global sources functions ***********************************************
	***************************************************************************************************************************/
	/* Select All sources */
	public function selectSources($others = null){
		$this->query('*','sources',$others);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	public function selectSource($id){
		$condition = " WHERE source_id = '$id'";
		$this->query('*', 'sources', $condition);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}
}