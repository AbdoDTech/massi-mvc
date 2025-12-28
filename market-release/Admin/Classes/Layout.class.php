<?php
class Layout extends MysqliConnect {

	/***************************************************************************************************************************
	***************************************************** edit layout functions ************************************************
	***************************************************************************************************************************/
	private $name, $title, $desc, $logo, $old_logo, $pass;

	public function setLayoutInfo($name, $title, $desc, $logo, $old_logo, $pass){
		$this->name    		= filter_var($name, FILTER_SANITIZE_STRING);
		$this->title    	= filter_var($title, FILTER_SANITIZE_STRING);
		$this->desc    		= filter_var($desc, FILTER_SANITIZE_STRING);
		$this->pass   	 	= filter_var($pass, FILTER_SANITIZE_STRING);
		$this->md5    		= md5(sha1($this->pass));
		$this->old_logo    	= $old_logo;
		$this->logo    		= $logo;
	}

	/* Check if inputs Are Empty */
	private function checkInputs(){
		if(empty($this->name)){
			$cheks['msg'] = 'SVP Entre le Nom de site';
			$cheks['status'] = 0;
		}elseif(empty($this->title)){
			$cheks['msg'] = 'SVP Entre la Titre de page d\'aceuil';
			$cheks['status'] = 0;
		}elseif(empty($this->desc)){
			$cheks['msg'] = 'SVP Entre la Description de page d\'aceuil';
			$cheks['status'] = 0;
		}elseif(empty($this->pass)){
			$cheks['msg'] = 'SVP Entre Votr mot de pass';
			$cheks['status'] = 0;
		}elseif($this->checkPass() == FALSE){
			$cheks['msg'] = 'Mot De Pass incorect :)';
			$cheks['status'] = 0;
		}elseif(empty($this->logo['name'])){
			$cheks['status'] = 2;
		}elseif(empty($this->old_logo)){
			$cheks['msg'] = 'dsl l\'opération a été échoué';
			$cheks['status'] = 0;
		}else{
			$cheks['status'] = 1;
		}
		return $cheks;
	}

	private function checkPass(){
		$id = $_SESSION['admin']['id'];
		$condition = " WHERE `admin_id` = '$id' AND `admin_password` = '$this->md5' AND `role` = 'boss'";
		$this->query('*', 'admins', $condition);
		$this->execute();
		if($this->rowCount() == 1){
			$result = TRUE;
		}else{
			$result = FALSE;
		}
		return $result;
	}

	private function dealWithPic(){
		$imageClass = new Image();
		$result = $imageClass->addImage($this->logo, 'layout');
		return $result;
	}

	private function updateLayout($logo){
		$data = "`site_name` = '$this->name', `tag_title` = '$this->title', `tag_desc` = '$this->desc', `site_logo` = '$logo'";
		$this->update("lay_out", $data , "lay_id", '2');
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = 'les information de site son modifie';
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a ete échoué';
		}
		return $result;
	}

	public function editLayout(){
		$result = $this->checkInputs();
		if($result['status'] == 1){
			$result = $this->dealWithPic();
			if($result['status'] == 1){
				unlink('../uplaod/layout/'.$this->old_logo);
				$image = $result['name'];
				$result = $this->updateLayout($image);
			}
		}elseif($result['status'] == 2){
			$image = $this->old_logo;
			$result = $this->updateLayout($image);
		}
		return $result;
	}

	/***************************************************************************************************************************
	***************************************************** Global layout functions **********************************************
	***************************************************************************************************************************/
	public function selectLayout(){
		$this->query('*', 'lay_out');
		$this->execute();
		$result = $this->fetch();
		return $result;
	}
}