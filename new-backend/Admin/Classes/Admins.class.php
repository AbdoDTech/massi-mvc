<?php
class Admins extends MysqliConnect {

    /*****************************************************************************************************************************
    **************************************************** start insert admin ******************************************************
    *****************************************************************************************************************************/
	private $name, $fullname, $email, $password, $role, $md5;

	public function setAdminInfo($name, $fullname, $email, $password, $role) {
		$this->name    		= filter_var($name, FILTER_SANITIZE_STRING);
		$this->fullname    	= filter_var($fullname, FILTER_SANITIZE_STRING);
		$this->email    	= filter_var($email, FILTER_SANITIZE_EMAIL);
		$this->password    	= filter_var($password, FILTER_SANITIZE_STRING);
		$this->role    		= filter_var($role, FILTER_SANITIZE_STRING);
		$this->md5    		= md5(sha1($this->password));
	}	

	/* Check if inputs Are Empty */
	private function checkInputs($id){
		if(empty($this->name)){
			$cheks['msg'] = 'SVP Entre le Nom d\'admin';
			$cheks['status'] = 0;
		}elseif(empty($this->fullname)){
			$cheks['msg'] = 'SVP Entre le Vrai Nom';
			$cheks['status'] = 0;
		}elseif(empty($this->email)){
			$cheks['msg'] = 'SVP Entre Votre Email Nom';
			$cheks['status'] = 0;
		}elseif(empty($this->password)){
			$cheks['msg'] = 'SVP Entre le Mot D\'pass';
			$cheks['status'] = 0;
		}elseif(empty($this->role)){
			$cheks['msg'] = 'SVP Selectione un Role';
			$cheks['status'] = 0;
		}elseif($this->checkName($id) === FALSE){
			$cheks['msg'] = 'SVP Veuillez Essayer un autre Nom ce Nom a été Pris';
			$cheks['status'] = 0;
		}elseif($id > 0 && $this->chackpass($id, $this->md5) == FALSE){
			$cheks['msg'] = 'Mot De Pass incorect :)';
			$cheks['status'] = 0;
		}else{
			$cheks['status'] = 1;
		}
		return $cheks;
	}

	private function chackpass($id, $md5){
		$condition = "WHERE `admin_id` = '$id' AND `admin_password` = '$md5'";
        $this->query('admin_id', "admins", $condition);
        $this->execute();
        if($this->rowCount() == 0){
        	return FALSE;
        }else {
            return TRUE;
        }
	}

	/* Check if Name exist */
	private function checkName($id){
		$condition = "WHERE (`admin_name` = '$this->name' OR `admin_email` = '$this->email') AND `admin_id` != '$id'";
        $this->query('admin_id', "admins", $condition);
        $this->execute();
        if($this->rowCount() == 0){
            return TRUE;
        }else {
        	return FALSE;
        }
    }

	/* Insert New Admin */
	private function insertAdmin(){
		$admin_info = "'$this->name', '$this->md5', '$this->email', '$this->fullname', '$this->role'";
		$this->insert('admins','`admin_name`, `admin_password`, `admin_email`, `full_name`, `role`', $admin_info);
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = $this->name.' a été ajouté comme '.$this->role.'.';
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a été échoué';
		}
		return $result;
	}

    public function addNewAdmin(){
    	$result = $this->checkInputs(0);
    	if($result['status'] == 1){
    		$result = $this->insertAdmin();
    	}
    	return $result;
    }

    /*****************************************************************************************************************************
    **************************************************** start update admin ******************************************************
    *****************************************************************************************************************************/

    private function updateAdmin($id, $data){
    	$this->update('admins', $data, 'admin_id', $id);
    	if($this->execute()){
    		return TRUE;
    	}else {
    		return FALSE;
    	}
    }

    /* change password */
    public function editPassword($pass_1, $pass_2, $pass_o, $id){
    	$pass_o = md5(sha1($pass_o));
    	$result = $this->checkPassChanges($pass_1, $pass_2, $pass_o, $id);
    	if($result['status'] == 1){
    		$pass_2 = md5(sha1($pass_2));
    		$data = "`admin_password` = '$pass_2'";
    		$respons = $this->updateAdmin($id, $data);
    		if($respons == TRUE){
    			$result['status'] = 1;
    			$result['msg'] = 'Le mot de passe a été changé';
    		}else{
    			$result['status'] = 0;
    			$result['msg'] = 'dsl l\'opération a été échoué';
    		}
    	}
    	return $result;
    }

    private function checkPassChanges($pass_1, $pass_2, $pass_o, $id){
    	if($pass_1 != $pass_2){
    		$result['status'] = 0;
    		$result['msg'] = 'Le nouveau mot de passe ne correspond pas';
    	}elseif($this->chackpass($id, $pass_o) == FALSE){
    		$result['msg'] = 'Mot De Pass incorect :)';
			$result['status'] = 0;
    	}else{
    		$result['status'] = 1;
    	}
    	return $result;
    }

    /* update admin info */
    public function editPersonelInfo($id){
    	$result = $this->checkInputs($id);
    	if($result['status'] == 1){
    		$data = "`admin_name` = '$this->name', `admin_email` = '$this->email', `full_name` = '$this->fullname'";
    		$respons = $this->updateAdmin($id, $data);
    		if($respons == TRUE){
    			$result['msg'] = 'Vous Information personelle son modifie';
    			$result['status'] = 1;
    		}else{
    			$result['msg'] = 'dsl l\'opération a été échoué';
    			$result['status'] = 0;
    		}
    	}
    	return $result;
    }

 	/* update admin role */
    public function updateAdminRole($id, $role){
    	$result = $this->checkUpdateInfo($id, $role);
    	if($result['status'] == 1){    		
    		$data = "`role` = '$role'";
    		if($this->updateAdmin($id, $data) == TRUE){
    			$admin = $this->selectAdmin($id);
    			$result['status'] = 1;
    			$result['msg'] = '<select class="admin-role" data-id="'.$admin['admin_id'].'">
						            <option class="real-role">'.$admin['role'].'</option>
						            <option value="admin">Admin</option>
						            <option value="moderateur">Modérateur</option>
						            <option value="livreur">Livreur</option>
						            <option value="boss">Boss</option>
						          </select>';
    		}else{
    			$admin = $this->selectAdmin($id);
    			$result['status'] = 2;
    			$result['msg'] = '<select class="admin-role" data-id="'.$admin['admin_id'].'">
						            <option class="real-role">'.$admin['role'].'</option>
						            <option value="admin">Admin</option>
						            <option value="moderateur">Modérateur</option>
						            <option value="livreur">Livreur</option>
						            <option value="boss">Boss</option>
						          </select>';
    		}

    	}
    	return $result;
    }

    private function checkUpdateInfo($id, $role){
    	$check = $this->selectAdmin($id);
    	$roles = array('boss', 'admin', 'moderateur', 'livreur');
    	if(is_string($check)){
    		$result['msg'] = $check;
    		$result['status'] = 0;
    	}elseif(!in_array($role, $roles)){
    		$result['msg'] = 'le rôle que vous choisissez n\'existe pas';
    		$result['status'] = 0;
    	}else{
    		$result['status'] = 1;
    	}
    	return $result;
    }

	/***************************************************************************************************************************
	*************************************************** search purchase functions **********************************************
	***************************************************************************************************************************/

	public function searchadmin($target, $key){
		$column = array('admin_name', 'full_name', 'admin_email', 'role');
		$col = $key > sizeof($column) || empty($key) ? 'admin_name' : $column[$key];
		$result = $this->findElement('admins', $col, $target);
		if($result['status'] == 0){
			$result['msg'] = 'Il n\'y a aucun Admin avec ces spécifications';
		}
		return $result;
	}

    /*****************************************************************************************************************************
    **************************************************** start select admin ******************************************************
    *****************************************************************************************************************************/

	/* Select All admins */
	public function selectAdmins($others = null){
		$this->query('*','admins',$others);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* Select One admin */
	public function selectAdmin($id){
		$my_raquest = " WHERE admin_id = '$id'";
		$this->query('*','admins',$my_raquest);
		$this->execute();
		if($this->rowCount() == 1){
			$result = $this->fetch();
		}else {
			$result = 'il n\'y a pas d\'administrateur avec cet identifiant';
		}
		return $result;
	}

	public function getStatistique(){
		$condition = "WHERE role != 'boss'";
		$allAdmins = $this->selectAdmins($condition);
		$caisse = 0;
		$delivry = 0;
		$modera = 0;
		foreach($allAdmins as $admin){
			if($admin['role'] == 'livreur'){
				$delivry += 1;
			}elseif($admin['role'] == 'admin'){
				$caisse += 1;
			}elseif($admin['role'] == 'moderateur'){
				$modera += 1;
			}
		}
		$respons['all'] = sizeof($allAdmins);
		$respons['delivry'] = $delivry;
		$respons['caisse'] = $caisse;
		$respons['moderateur'] = $modera;
		return $respons;
	}
}	