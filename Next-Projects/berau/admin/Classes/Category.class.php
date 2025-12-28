<?php
class Category extends MysqliConnect{
	
	private $name, $role, $parent;

	/* Set Information */
	public function SetInfoCate($name, $role, $parent = null){
		$this->name   = $name;
		$this->role   = $role;
		$this->parent = $parent;

	}
 	
 	/* Insert New Category */
	public function insertNewCat(){
		if($this->ChekInputValidity() == 0){
			$cat_value = "'$this->name', '$this->parent', '$this->role'";
			$this->insert('category', '`cat_name`, `parent_id`, `role`', $cat_value);
			if($this->execute()){
				return 0;
			}else{
				return 1;
			}
		}else{
			$ret = $this->ChekInputValidity();
			return $ret;
		}
	}

	/* Check Info Validity */
	private function ChekInputValidity(){

		if(empty($this->name)){
			return 1;
		}elseif($this->role == null){
			return 2;
		}else{
			return 0;
		}
	}

	/* Select All Categorys Depanding On Id */
	public function selectAllCat($id = null){
		$this->query('*', 'category', "WHERE parent_id = '{$id}'");
		if($this->execute()){
			$respond = $this->fetchAll();
			return $respond;
		}else{
			return 1;
		}
	}

	/* Select All Categorys */
	public function selectAllCategory(){
		$this->query('*', 'category');
		if($this->execute()){
			$respond = $this->fetchAll();
			return $respond;
		}else{
			return 1;
		}
	}

	/* Get Ctegory By Id */
	public function getCategoryNameById($id) {
		$result = $this->getFatherCategory($id);
		return $result;
	}

	public function getFatherCategory($id){
		$this->query('cat_id, cat_name', 'category', "WHERE cat_id = '{$id}'");
		$this->execute();
		$retour = $this->fetch();
		return $retour;
	}

	/* Get Parent Categorys */
	public function getCategoryParent(){
		$this->query('cat_id, cat_name', 'category', "WHERE role = 0");
		$this->execute();
		$retour = $this->fetchAll();
		return $retour;
	}

}