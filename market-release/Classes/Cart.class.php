<?php

class Cart extends MysqliConnect {

	/***************************************************************** 
	******************** add product to cart *************************
	*****************************************************************/

	private $prod_id, $qnt, $client;

	public function setCartInfo($prod_id, $qnt, $client) {
		$this->prod_id    	= filter_var($prod_id, FILTER_SANITIZE_NUMBER_INT);
		$this->qnt 			= filter_var($qnt, FILTER_SANITIZE_NUMBER_INT);
		$this->client    	= $client;
	}

	private function checkProdInfo(){
		$produit = $this->selectOne($this->prod_id);
		if(!is_numeric($this->prod_id) || $this->prod_id <= 0) {
			$result['status'] = 0;
			$result['msg'] = 'erreur lors de l\'ajout du produit, certaines informations manquent';
		}elseif($produit === 0){
			$result['status'] = 0;
			$result['msg'] = 'erreur lors de l\'ajout du produit, certaines informations manquent';
		}elseif(!is_numeric($this->qnt) || $this->qnt > $produit['prod_quanti'] || $this->qnt == 0){
			$result['status'] = 0;
			$result['msg'] = 'erreur lors de l\'ajout du produit, certaines informations manquent';
		}else{
			$result['status'] = 1;
			$result['product'] = $produit;
		}
		return $result;
	}

	private function addNewTempOrder($price){
		$inputs = "'Command', 'Command', '$this->client', '$price', now()";
		$this->insert('temp_order','`temp_name`, `temp_type`, `temp_client`, `temp_price`, `creat_date`', $inputs);
		if($this->execute()){
			$last_id = $this->lastId();
			$result['order'] = $last_id;
			$result['status'] = 1;
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a été échoué';
		}
		return $result;
	}

	private function addProductDetail($ord_id, $price, $name){
		$inputs = "$ord_id, $this->prod_id, $this->qnt, $price, now()";
		$this->insert('temp_detail','`detail_father`, `detail_prod`, `detail_quanti`, `total_price`, `detail_date`', $inputs);
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = '"'.$name.'" a eté ajouter a votre Panie merci ;)';
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a été échoué';
		}
		return $result;
	}

	private function checkIfCartExist($user = null){
		if(empty($user)){
			$my_raquest = " WHERE temp_client = '$this->client'";
		}else {
			$my_raquest = " WHERE temp_client = '$user'";
		}
		$this->query('*','temp_order',$my_raquest);
		$this->execute();
		$result = $this->rowCount();
		return $result;
	}

	private function checkandAddtoCart($prod){
		$result = $this->checkIfCartExist();
		$name = $prod['prod_name'];
		$price = $prod['prod_sell'] * $this->qnt;
		/* whene client already started an order */
		if($result == 1){
			$result = $this->fetch();
			$data = "`temp_price` = `temp_price` + '$price'";
			$this->update("temp_order", $data , "temp_id", $result['temp_id']);
			if($this->execute()){
				$result = $this->addProductDetail($result['temp_id'], $price, $name);
			}else {
				$result['status'] = 0;
				$result['msg'] = 'dsl l\'opération a été échoué';
			}
		/* whene client didnt start an order already */	
		}else{
			$result = $this->addNewTempOrder($price);
			if($result['status'] == 1){
				$result = $this->addProductDetail($result['order'], $price, $name);
			}
		}
		return $result;
	}

	public function insertToCart(){
		/* check if inputs not empty */
		$result = $this->checkProdInfo();
		if($result['status'] == 1){
			$prod = $result['product'];
			$result = $this->checkandAddtoCart($prod);
		}
		return $result;
	}

	/***************************************************************** 
	***************** show product of my cart ************************
	*****************************************************************/

	public function getProductNum($client){
		/* Select Temporare Order */
		$my_request = " WHERE temp_client = '$client'";
		$this->query('*','temp_order',$my_request);
		$this->execute();
		if($this->rowCount() > 0){
			$result = $this->fetch();
			$father = $result['temp_id'];
			/* Count How Many Product Selected */
			$scd_request = " WHERE detail_father = '$father'";
			$this->query('detail_id','temp_detail',$scd_request);
			$this->execute();
			$result = $this->rowCount();
		}else {
			$result = 0;
		}
		return $result;
	}

	private function selectProdDetail($id){
		$my_request = "WHERE detail_father = '$id'";
		$this->query('*','temp_detail',$my_request);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* Select One product */
	private function selectOne($id){
		$my_raquest = " WHERE prod_id = '$id'";
		$this->query('*','product',$my_raquest);
		$this->execute();
		if($this->rowCount() > 0){
			$result = $this->fetch();
		}else{
			$result = 0;
		}
		return $result;
	}

	public function fetchNotification($user){
		/* check if visiture started a command or a wish list */
		$result = $this->checkIfCartExist($user);
		if($result == 1){
			/* get the id of the command or wishlist and select all product belong to it */
			$panie = $this->fetch();
			$details = $this->selectProdDetail($panie['temp_id']);
			$prods = array();
			/* get the nessaccery info about the product */
			foreach($details as $detail){
				$produit = $this->selectOne($detail['detail_prod']);
				$new_info = array();
				$new_info['r_id'] = $detail['detail_id'];
				$new_info['id'] = $produit['prod_id'];
				$new_info['qnt'] = $detail['detail_quanti'];
				$new_info['price'] = $detail['total_price'];
				$new_info['name'] = $produit['prod_name'];
				$new_info['desc'] = $produit['prod_desc'];
				$new_info['imag'] = $produit['prod_img'];
				array_push($prods, $new_info);
			}
			$respons['status'] = 1;
			$respons['rsp'] = $prods;
			$respons['father']['t-price'] = $panie['temp_price'];
			$respons['father']['prods'] = $this->getProductNum($user);
			
		}else {
			$respons['rsp'] = 'DSL Votre Panie est vierge : selectioner quelque produit';
			$respons['status'] = 0;
		}
		return $respons;
	}

	/***************************************************************** 
	********************** get buyed products ************************
	*****************************************************************/

	public function getBuyedProducts($user){
		$cart = $this->checkIfCartExist($user);
		if($cart == 1){
			$orderId = $this->fetch();
			$prods = $this->selectProdDetail($orderId['temp_id']);
			if(is_array($prods)){
				$ids = array('');
				foreach($prods as $prod){
					$id = $prod['detail_prod'];
					array_push($ids, $id);
				}
				$result['prods'] = $ids;
				$result['number'] = sizeof($ids) - 1;
				$result['status'] = 1;
			}else{
				$result['status'] = 0;
			}
		}else{
			$result['status'] == 0;
		}
		return $result;
	}

	/***************************************************************** 
	******************* remove product from cart *********************
	*****************************************************************/

	private function removeProdFromCart($id){
		$this->delete('temp_detail', 'detail_id', $id);
		if($this->execute()){
			$result['status'] = 1;
		}else {
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a été échoué';
		}
		return $result;
	}

	private function updateOrderPrice($new_price, $id, $user){
		/* count the new price and update the father */
		$data = "`temp_price` = `temp_price` - '$new_price'";
		$this->update("temp_order", $data, "temp_id", $id);
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = 'produit retiré de votre panier avec succès';
			$result['number'] = $this->getProductNum($user);
		}else {
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a été échoué';
		}
		return $result;
	}

	private function checkIfProdInCart($cart, $prodId){
		$my_request = " WHERE detail_father = '$cart' AND detail_prod = '$prodId'";
		$this->query('*','temp_detail',$my_request);
		$this->execute();
		if($this->rowCount() == 1){
			$result['detail'] = $this->fetch();
			$result['status'] = 1;
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a été échoué';
		}
		return $result;
	}

	private function checkProdAndList($user, $prodId){
		$cart = $this->checkIfCartExist($user);
		if($cart == 1){
			$cart = $this->fetch();
			$result = $this->checkIfProdInCart($cart['temp_id'], $prodId);
			$result['amount'] = $cart['temp_price'];
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a été échoué';
		}
		return $result;
	}

	public function deleteProdFromCart($user, $prodId){
		$result = $this->checkProdAndList($user, $prodId);
		if($result['status'] == 1){
			$prod = $result['detail'];
			$amount = $result['amount'];
			$result = $this->removeProdFromCart($prod['detail_id']);
			if($result['status'] == 1){
				$result = $this->updateOrderPrice($prod['total_price'], $prod['detail_father'], $user);
				$result['price'] = $amount - $prod['total_price'];
			}
		}
		return $result;
	}
}	