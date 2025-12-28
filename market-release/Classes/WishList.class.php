<?php

class WishList extends MysqliConnect {

	/***************************************************************** 
	***************** start set and check functions ******************
	*****************************************************************/
	private $prod_id, $client;

	public function setListInfo($prod_id, $client) {
		$this->prod    		= $this->selectOneProd($prod_id);
		$this->client    	= $client;
	}

	private function checkProdInfo(){
		if(is_array($this->prod) == FALSE){
			$result['msg'] = 'erreur lors de l\'ajout du produit, certaines informations manquent';
			$result['status'] = 0;
		}else {
			$result['status'] = 1;
		}
		return $result;
	}

	private function checkIflistExist($user = null){
		if(empty($user)){
			$my_raquest = " WHERE list_client = '$this->client'";
		}else {
			$my_raquest = " WHERE list_client = '$user'";
		}
		$this->query('*','wish_list',$my_raquest);
		$this->execute();
		$result = $this->rowCount();
		return $result;
	}

	/***************************************************************** 
	*********************** remove from list *************************
	*****************************************************************/

	/* remove from wish list */
	private function DeleteListItem($id){
		$this->delete('list_prods', 'item_id', $id);
		if($this->execute()){
			$result['status'] = 1;
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a été échoué';
		}
		return $result;
	}

	private function checkItemInList(){
		$list = $this->checkIflistExist();
		if($list == 1){
			$list = $this->fetch();
			$condition = " WHERE list_id = {$list['list_id']} AND prod_id = {$this->prod['prod_id']}";
			$this->query('*', 'list_prods', $condition);
			$this->execute();
			if($this->rowCount() > 0){
				$result['item'] = $this->fetch();
				$result['status'] = 1;
			}else{
				$result['status'] = 0;
				$result['status'] = 'dsl l\'opération a été échoué';
			}
		}else{
			$result['status'] = 0;
			$result['status'] = 'dsl l\'opération a été échoué';
		}
		return $result;
	}

	public function removeFromList(){
		$result = $this->checkProdInfo();
		if($result['status'] == 1){
			$result = $this->checkItemInList();
			if($result['status'] == 1){
				$result = $this->DeleteListItem($result['item']['item_id']);
			}
		}
		return $result;
	}

	/***************************************************************** 
	******************** add product to list *************************
	*****************************************************************/

	private function addNewWishList(){
		$inputs = "'$this->client', now()";
		$this->insert('wish_list','`list_client`, `list_date`', $inputs);
		if($this->execute()){
			$result['id'] = $this->lastId();
			$result['status'] = 1;
		}else{
			$result['status'] = 0;
			$result['status'] = 'dsl l\'opération a été échoué';
		}
		return $result;
	}

	private function addProductToList($ord_id){
		$inputs = "'$ord_id', {$this->prod['prod_id']}, now()";
		$this->insert('list_prods','`list_id`, `prod_id`, `add_date`', $inputs);
		if($this->execute()){
			$result['status'] = 1;
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a été échoué';
		}
		return $result;
	}

	private function checkandAddtolist(){
		$result = $this->checkIflistExist();
		/* whene client already started a command */
		if($result == 1){
			$list = $this->fetch();
			$result = $this->addProductToList($list['list_id']);
		/* whene client didnt start a command already */	
		}else{
			$result = $this->addNewWishList();
			if($result['status'] == 1){
				$result = $this->addProductToList($result['id']);
			}
		}
		return $result;
	}

	public function insertToList(){
		/* check if inputs not empty */
		$result = $this->checkProdInfo();
		if($result['status'] == 1){
			$result = $this->checkandAddtolist();
		}
		return $result;
	}

	/***************************************************************** 
	********************* get loved products *************************
	*****************************************************************/

	public function getsavedProducts($user){
		$list = $this->checkIflistExist($user);
		if($list == 1){
			$list = $this->fetch();
			$prods = $this->selectProdDetail($list['list_id'], '');
			if(is_array($prods)){
				$ids = array('');
				foreach($prods as $prod){
					$id = $prod['prod_id'];
					array_push($ids, $id);
				}
				$result['prods'] = $ids;
				$result['status'] = 1;
			}else{
				$result['status'] = 0;
			}
		}else{
			$result['status'] = 0;
		}
		return $result;
	}

	/***************************************************************** 
	******************** start get functions *************************
	*****************************************************************/

	/* start fetch notifications */
	private function selectProdDetail($id, $limit){
		$my_request = " WHERE list_id = '$id'".$limit;
		$this->query('*', 'list_prods', $my_request);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	private function selectOneProd($id){
		$my_raquest = " WHERE prod_id = '$id'";
		$this->query('*','product',$my_raquest);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

	public function countLikedProds($client){
		/* Select Temporare Order */
		$my_request = " WHERE list_client = '$client'";
		$this->query('*','wish_list',$my_request);
		$this->execute();
		if($this->rowCount() > 0){
			$result = $this->fetch();
			$father = $result['list_id'];
			/* Count How Many Product Selected */
			$scd_request = " WHERE list_id = '$father'";
			$this->query('item_id','list_prods',$scd_request);
			$this->execute();
			$result = $this->rowCount();
		}else {
			$result = 0;
		}
		return $result;
	}

	public function fetchWishList($user, $type, $limit){
		/* check if visiture started a command or a wish list */
		$result = $this->checkIflistExist($user);
		$respons = array();
		if($result > 0){
			/* get the id of the command or wishlist and select all product belong to it */
			$panie = $this->fetch();
			$details = $this->selectProdDetail($panie['list_id'], $limit);
			$prods = array();
			/* get the nessaccery info about the product */
			foreach($details as $detail){
				$produit = $this->selectOneProd($detail['prod_id']);
				$new_info = array();
				$new_info['id'] = $detail['item_id'];
				$new_info['qnt'] = $detail['prod_quanti'];
				$new_info['name'] = $produit['prod_name'];
				$new_info['desc'] = $produit['prod_desc'];
				$new_info['imag'] = $produit['prod_img'];
				$new_info['price'] = $produit['prod_sell'];
				array_push($prods, $new_info);
			}
			$respons['father']['prods'] = $this->countLikedProds($user);
			$respons['status'] = 1;
			$respons['rsp'] = $prods;
			
		}else {
			$respons['rsp'] = 'Votre Wish List est vierge';
			$respons['status'] = 0;
		}
		return $respons;
	}

	/* start selecting wish list */
	private function selectListInfo($client){
		$request = " WHERE list_client = '$client'";
		$this->query('list_id','wish_list',$request);
		$this->execute();
		if($this->rowCount() > 0){
			$id = $this->fetch();
			$scd_request = " WHERE list_id = {$id['list_id']} ORDER BY add_date LIMIT 14";
			$this->query('prod_id','list_prods',$scd_request);
			$this->execute();
			if($this->rowCount() > 0){
				$respons['content'] = $this->fetchAll();
				$respons['status'] = 1;
			}else{
				$respons['content'] = 'Vous N\'avez Enregistré Aucun Produit';
				$respons['status'] = 0;
			}
		}else{
			$respons['content'] = 'Vous N\'avez Enregistré Aucun Produit';
			$respons['status'] = 0;
		}
		return $respons;
	}

	public function selectWishList($client){
		$result = $this->selectListInfo($client);
		if($result['status'] == 1){
			$prods = array();
			foreach($result['content'] as $info){
				$prod = $this->selectOneProd($info['prod_id']);
				array_push($prods, $prod);
			}
			$result['content'] = $prods;
		}
		return $result;
	}

}