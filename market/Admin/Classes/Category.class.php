<?php

class Category extends MysqliConnect {

	/***************************************************************************************************************************
	******************************************************** insert new category ***********************************************
	***************************************************************************************************************************/
	private $name, $description, $image, $level, $father, $admin, $lodpic;

	public function setCategoryInfo($name, $description, $image, $level, $father, $admin, $oldpic = null) {
		$this->name    		= $name;
		$this->description  = $description;
		$this->image  		= $image;
		$this->level    	= $level;
		$this->father    	= $father;
		$this->admin    	= $admin;
		$this->oldpic    	= $oldpic;
	}	

	/* Check if inputs Are Empty */
	private function checkInputs($id = null){
		if(empty($this->name)){
			$cheks['msg'] = 'SVP Entre le Nom d\'Categorie';
			$cheks['status'] = 0;
		}elseif(empty($this->description)){
			$cheks['msg'] = 'SVP Entre la Description';
			$cheks['status'] = 0;
		}elseif($this->level == 1 && empty($this->father)){
			$cheks['msg'] = 'SVP Sélectionner le pere de ce Categorie';
			$cheks['status'] = 0;
		}elseif($this->level == 0 && !empty($this->father)){
			$cheks['msg'] = 'Vous ne pouvez pas Sélectionner une Catégorie pour une Catégorie';
			$cheks['status'] = 0;
		}elseif($this->checkName($id) === FALSE){
			$cheks['msg'] = 'SVP Veuillez Essayer un autre Nom ce Nom a été Pris';
			$cheks['status'] = 0;
		}elseif(empty($this->image['name'])){
			$cheks['msg'] = 'SVP selectioner une image';
			$cheks['status'] = 2;
		}else{
			$cheks['status'] = 1;
		}
		return $cheks;
	}

	/* Check if Name exist */
	private function checkName($id = null){
		$condi = $id !== null ? ' AND cat_id != ' . $id : '';
		$condition = "WHERE `cat_name` = '$this->name'" . $condi;
        $this->query('cat_id', "category", $condition);
        $this->execute();
        if($this->rowCount() == 0){
            return TRUE;
        }else {
        	return FALSE;
        }
    }

	/* Insert New category */
	private function insertCategory(){
		$imageClass = new Image();
		$result = $imageClass->addImage($this->image, 'category');
		if($result['status'] == 1){
			$cat_info = "'$this->name', '$this->description', '$this->level', '$this->father', '$this->admin', '{$result['name']}'";
			$this->insert('category','`cat_name`, `cat_description`, `cat_level`, `cat_father`, `admin_id`, `cat_picture`', $cat_info);
			if($this->execute()){
				$result['status'] = 1;
				$result['msg'] = 'la catègorie a été ajouté';
			}else{
				$result['status'] = 0;
				$result['msg'] = 'dsl l\'opération a ete échoué';
			}
		}
		return $result;
	}

	public function addNewCat(){
		$result = $this->checkInputs();
		if($result['status'] == 1){
			$result = $this->insertCategory();
		}
		return $result;
	}

	/***************************************************************************************************************************
	*************************************************** edite category functions ***********************************************
	***************************************************************************************************************************/

	private function dealWithPic(){
		if(unlink('../uplaod/category/'.$this->oldpic)){
			$imageClass = new Image();
			$result = $imageClass->addImage($this->image, 'category');
		}else {
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a ete échoué';
		}
		return $result;
	}

	/* updat category */
	private function updateCategory($id, $image) {
		$info = "`cat_name` = '$this->name', 
				`cat_description` = '$this->description', 
				`cat_level` = '$this->level', 
				`cat_father` = '$this->father', 
				`admin_id` = '$this->admin',
				`cat_picture` = '$image'";
		$this->update("category", $info , "cat_id", $id);
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = 'la catégorie a été modifie';
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a ete échoué';
		}
		return $result;
	}

	public function editCategory($id){
		$result = $this->checkInputs($id);
		if($result['status'] == 1){
			$result = $this->dealWithPic();
			if($result['status'] == 1){
				$image = $result['name'];
				$result = $this->updateCategory($id, $image);
			}
		}elseif($result['status'] == 2){
			$image = $this->oldpic;
			$result = $this->updateCategory($id, $image);
		}
		return $result;
	}

	/***************************************************************************************************************************
	*************************************************** search category functions **********************************************
	***************************************************************************************************************************/

	private function realSearch($target, $key){
		$col = array('cat_name', 'cat_description', 'cat_father');
		$column = $key >= sizeof($col) ? 'cat_description' : $col[$key];
		$result = $this->findElement('category', $column, $target);
		if($result['status'] == 0){
			$result['msg'] = 'Il n\'y a aucun catégorie avec ces spécifications';
		}
		return $result;
	}

	public function searchcategory($target, $key){
		if($key == 2){
			$condition = " WHERE cat_name LIKE '%$target%' AND cat_level = 0";
			$result = $this->selectCatChildren($condition);
			if($result > 0){
				$father = $this->fetch();
				$target = $father['cat_id'];
				$result = $this->realSearch($target, $key);
			}else{
				$result['status'] = 0;
				$result['msg'] = 'Il n\'y a aucun catégorie avec ces spécifications';
			}
		}else{
			$result = $this->realSearch($target, $key);
		}
		return $result;
	}

	/***************************************************************************************************************************
	****************************************************** global category funcs ***********************************************
	***************************************************************************************************************************/

	/* Select All categorys */
	public function selectCategorys($others = null){
		$this->query('*','category',$others);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* Select One category */
	public function selectCategory($id){
		$my_raquest = " WHERE cat_id = '$id'";
		$this->query('*','category',$my_raquest);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

	/* Select category children */
	public function selectCatChildren($others = null){
		$this->query('*','category',$others);
		$this->execute();
		$result = $this->rowCount();
		return $result;
	}

	public function getStatistique(){
		$category = $this->selectCategorys();
		$respons['all'] = sizeof($category);
		$respons['fathers'] = 0;
		$respons['child'] = 0;
		$respons['value'] = 0;
		foreach($category as $cat){
			if($cat['cat_level'] == 0){
				$respons['fathers'] += 1;
			}elseif($cat['cat_level'] == 1){
				$respons['child'] += 1;
			}
		}
		return $respons;
	}

}