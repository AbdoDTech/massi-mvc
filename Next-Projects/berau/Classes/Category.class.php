<?php
class Category extends MysqliConnect{

	/* Select All Categorys */

	public function selectAllCat($id){
		$this->query('*', 'category', "WHERE parent_id = '{$id}'");
		if($this->execute()){
			$respond = $this->fetchAll();
			return $respond;
		}else{
			return 1;
		}
	}

}