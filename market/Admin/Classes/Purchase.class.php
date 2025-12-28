<?php

class Purchase extends MysqliConnect {

	/***************************************************************************************************************************
	******************************************************** insert new purchase ***********************************************
	***************************************************************************************************************************/

	private $source, $paid, $length, $prods, $sourceType;

	public function setpurchaseinfo($source, $paid, $length, $prods, $sourceType){
		$this->source    	= filter_var($source, FILTER_SANITIZE_STRING);
		$this->paid  		= filter_var($paid, FILTER_SANITIZE_NUMBER_INT);
		$this->length   	= filter_var($length, FILTER_SANITIZE_NUMBER_INT);
		$this->prods  		= $prods;
		$this->type  		= $sourceType;
	}

	/* Check if inputs Are Empty */
	private function checkInputs(){
		$checkpro = $this->checkProds();
		if(empty($this->source)){
			$result['status'] = 0;
			$result['msg'] = 'Veuillez saisir le nom de Fournisseur';
		}elseif(empty($this->paid)){
			$result['status'] = 0;
			$result['msg'] = 'Veuillez saisir le montant payé';
		}elseif($checkpro['status'] == 0){
			$result['status'] = 0;
			$result['msg'] = $checkpro['msg'];
		}else{
			$result['status'] = 1;
		}
		return $result;
	}

	private function checkProds(){
		for ($i=0; $i < $this->length; $i++) { 
			$x = $i + 1;
			if(empty($this->prods[$i]['code']) || $this->prods[$i]['code'] < 1){
				$result['status'] = 0;
				$result['msg'] = 'confirmer le code-barres de produit numero '.$x;
				break;
			}elseif(empty($this->prods[$i]['qnt']) || $this->prods[$i]['qnt'] < 1){
				$result['status'] = 0;
				$result['msg'] = 'confirmer la quantitie de produit numero '.$x;
				break;
			}elseif(empty($this->prods[$i]['buy']) || $this->prods[$i]['buy'] < 1){
				$result['status'] = 0;
				$result['msg'] = 'confirmer le prix d\'achat de produit numero '.$x;
				break;
			}else{
				$result['status'] = 1;
			}
		}
		return $result;
	}

	private function countPrice(){
		$price = 0;
		for ($i=0; $i < $this->length; $i++) { 
			$price += $this->prods[$i]['buy'] * $this->prods[$i]['qnt'];
		}
		return $price;
	}

	private function insertPurchase(){
		$tprice = $this->countPrice();
		$reste = $tprice - $this->paid;
		$admin = $_SESSION['admin']['real_name'];
		$purnaum = mt_rand(1000, 9999).$this->length;
		$col = "`purchase_num`, `total_amount`, `paid_amount`, `remaining_amount`, `resource`, `admin`, `purchase_date`";
		$val = "'$purnaum', '$tprice', '$this->paid', '$reste', '$this->source', '$admin', now()";
		$this->insert("purchase", $col, $val);
		if($this->execute()){
			$result['status'] = 1;
			$result['tprice'] = $tprice;
			$result['reste'] = $reste;
			$result['admin'] = $admin;
			$result['purchase'] = $this->lastId();
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a ete échoué';
		}
		return $result;
	}

	private function insertSource($depts){
		if($this->type == 'new'){
			$col = "`source_name`, `phone`, `depts`, `operations`, `category`, `brand`";
			$val = "'$this->source', '0', '$depts', '1', 'inconnu', 'inconnu'";
			$this->insert("sources", $col, $val);
			$this->execute();
		}elseif($this->type == 'old'){
			$info = "`depts` = `depts` + '$depts', `operations` = `operations` + 1";
			$this->update("sources", $info , "source_name", $this->source);
			$this->execute();
		}
	}

	private function insertDetail($purchase, $codbar, $prod_id, $buy, $qnt, $price){
		$col = "`purchase_id`, `code_bar`, `prod_id`, `unit_price`, `quantitie`, `total_price`";
		$val = "'$purchase', '$codbar', '$prod_id', '$buy', '$qnt', '$price'";
		$this->insert("purchase_detail", $col, $val);
		$this->execute();
	}

	private function updateProdQnt($id, $qnt, $buy, $sell){
		$info = "`prod_quanti` = '$qnt', `prod_buy` = '$buy', `prod_sell` = '$sell', `old_price` = '0', `remise` = '0'";
		$this->update("product", $info , "prod_id", $id);
		$this->execute();
	}

	private function dealWithProdDetail($purchase){
		$result['new'] = 0;
		$result['old'] = 0;
		for ($i=0; $i < $this->length; $i++) { 
			$codbar = $this->prods[$i]['code'];
			$buy = $this->prods[$i]['buy'];
			$sell = $this->prods[$i]['sell'];
			$qnt = $this->prods[$i]['qnt'];
			$price = $buy * $qnt;
			$this->query('*', 'product', " WHERE prod_cod = '$codbar'");
			$this->execute();
			if($this->rowCount() == 1){
				$prod = $this->fetch();
				/*insert purchase detail*/
				$this->insertDetail($purchase['purchase'], $codbar, $prod['prod_id'], $buy, $qnt, $price);
				/*update product quantitie*/
				$qnt = $this->prods[$i]['qnt'] + $prod['prod_quanti'];
				$this->updateProdQnt($prod['prod_id'], $qnt, $buy, $sell);
				$result['old'] += 1;
			}else{
				$this->insertDetail($purchase['purchase'], $codbar, '0', $buy, $qnt, $price);
				$result['new'] += 1;
			}
		}
		return $result;
	}

	public function newPurchase(){
		$result = $this->checkInputs();
		if($result['status'] == 1){
			$result = $this->insertPurchase();
			if($result['status'] == 1){
				$this->insertSource($result['reste']);
				$repns = $this->dealWithProdDetail($result);
				$all = $repns['new'] + $repns['old'];
				$result['msg'] = '<a href="?content=product">les'.$all.' produits ont été ajoutés</br> 
									vous avez '.$repns['new'].' nouveaux produits</br> 
									 Ajouter Les Produit</a>';
			}
		}
		return $result;
	}

	/***************************************************************************************************************************
	*************************************************** search purchase functions **********************************************
	***************************************************************************************************************************/

	public function searchPurchase($target, $key){
		$column = array('purchase_num', 'admin', 'resource');
		$col = $key > sizeof($column) ? 'resource' : $column[$key];
		$result = $this->findElement('purchase', $col, $target);
		if($result['status'] == 0){
			$result['msg'] = 'Il n\'y a aucun Bon D\'achat avec ces spécifications';
		}
		return $result;
	}

	/***********************************************************************************************************************************
	****************************************************** purchase global functions ***************************************************
	***********************************************************************************************************************************/

	/* Select All purchases */
	public function selectPurchases($others = null){
		$this->query('*','purchase',$others);
		$this->execute();
		if($this->rowCount() > 0){
			$result['content'] = $this->fetchAll();
			$result['status'] = 1;
		}else {
			$result['status'] = 0;
			$result['content'] = '';
		}
		return $result;
	}

	/* Select One purchase */
	public function selectPurchase($id){
		$my_raquest = " WHERE purchase_id = '$id'";
		$this->query('*','purchase',$my_raquest);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

	/* select purchase detail */
	private function selectPurchaseDetail($id){
		$my_raquest = " WHERE purchase_id = '$id'";
		$this->query('*','purchase_detail',$my_raquest);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* select purchase detail */
	public function selectTheDetail($id){
		$my_raquest = " WHERE detail_id = '$id'";
		$this->query('*','purchase_detail',$my_raquest);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

	private function selectAproduct($id){
		$condition = " WHERE prod_id = '$id'";
		$this->query('prod_name', 'product', $condition);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

	public function getPurechaseDetail($id){
		$details = $this->selectPurchaseDetail($id);
		$result = array();
		foreach($details as $detail){
			$id = $detail['prod_id'];
			if($id == 0){
				$prod['name'] = 'Non spécifié';
				$prod['qnt'] = $detail['quantitie'];
				$prod['buy'] = $detail['unit_price'];
				$prod['price'] = $detail['total_price'];
			}elseif($id != 0){
				$prod_name = $this->selectAproduct($id);
				$prod['name'] = $prod_name['prod_name'];
				$prod['qnt'] = $detail['quantitie'];
				$prod['buy'] = $detail['unit_price'];
				$prod['price'] = $detail['total_price'];
			}
			array_push($result, $prod);
		}
		return $result;
	}

/***********************************************************************************************************************************
****************************************************** statistique functions *******************************************************
***********************************************************************************************************************************/

	public function getStatistique($date){
		$condition = " WHERE purchase_date > '$date'";
		$purchase_status = $this->selectPurchases($condition);
		$purchases = $purchase_status['content'];
		$respons['all'] = 0;
		$respons['payed'] = 0;
		$respons['debts'] = 0;
		$respons['prods'] = 0;
		if(!empty($purchases)){
			foreach($purchases as $purchase){
				$prods = $this->selectPurchaseDetail($purchase['purchase_id']);
				$respons['all'] += $purchase['total_amount'];
				$respons['payed'] += $purchase['paid_amount'];
				$respons['debts'] += $purchase['remaining_amount'];
				$respons['prods'] += sizeof($prods);
			}
		}
		return $respons;
	}
}