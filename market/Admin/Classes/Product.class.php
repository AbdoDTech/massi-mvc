<?php

class Product extends MysqliConnect {

	/***************************************************************************************************************************
	******************************************************** insert new product ************************************************
	***************************************************************************************************************************/

	private $name, $description, $buy, $weight, $sell, $quanti, $alert, $cat, $codebar, $image, $oldpic;

	public function setProductInfo($name, $description, $buy, $sell, $weight, $quanti, $alert, $cat, $codebar, $image, $oldpic = null) {
		$this->name    		= filter_var($name, FILTER_SANITIZE_STRING);
		$this->description  = filter_var($description, FILTER_SANITIZE_STRING);
		$this->buy    		= filter_var($buy, FILTER_SANITIZE_NUMBER_INT);
		$this->sell   	 	= filter_var($sell, FILTER_SANITIZE_NUMBER_INT);
		$this->weight   	= filter_var($weight, FILTER_SANITIZE_NUMBER_INT);
		$this->quanti    	= filter_var($quanti, FILTER_SANITIZE_NUMBER_INT);
		$this->alert    	= filter_var($alert, FILTER_SANITIZE_NUMBER_INT);
		$this->cat   		= filter_var($cat, FILTER_SANITIZE_NUMBER_INT);
		$this->codebar    	= filter_var($codebar, FILTER_SANITIZE_NUMBER_INT);
		$this->image  		= $image;
		$this->oldpic  		= $oldpic;
	}

	/* Check if inputs Are Empty */
	private function checkInputs($id){
		if(empty($this->name)){
			$cheks['msg'] = 'SVP Entre le Nom de produit';
			$cheks['status'] = 0;
		}elseif(empty($this->description)){
			$cheks['msg'] = 'SVP Entre la Description';
			$cheks['status'] = 0;
		}elseif($this->checkDesc($id) === FALSE){
			$cheks['msg'] = 'cette description appartient à un produit existant';
			$cheks['status'] = 0;
		}elseif(empty($this->sell)){
			$cheks['msg'] = 'SVP Entre le prix de vente';
			$cheks['status'] = 0;
		}elseif(empty($this->buy)){
			$cheks['msg'] = 'SVP Entre le prix d\'achat';
			$cheks['status'] = 0;
		}elseif(empty($this->weight)){
			$cheks['msg'] = 'SVP Entre le poid de produit';
			$cheks['status'] = 0;
		}elseif(empty($this->quanti)){
			$cheks['msg'] = 'SVP Entre le Quantitie';
			$cheks['status'] = 0;
		}elseif(empty($this->cat)){
			$cheks['msg'] = 'SVP Choises la categorie';
			$cheks['status'] = 0;
		}elseif(empty($this->codebar)){
			$cheks['msg'] = 'SVP ajouter le Code Bar';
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
	private function checkDesc($id){
        $this->query('prod_id', "product", "WHERE `prod_desc` = '$this->description' AND `prod_id` != '$id'");
        $this->execute();
        if($this->rowCount() == 0){
            return TRUE;
        }else {
        	return FALSE;
        }
    }

	/* Insert New Admin */
	private function insertProduct(){
		$imageClass = new Image();
		$result = $imageClass->addImage($this->image, 'product');
		if($result['status'] == 1){
			$val = "'$this->name', 
					'$this->description', 
					'$this->weight', 
					'$this->quanti', 
					'$this->alert', 
					'$this->sell', 
					'$this->buy', 
					'$this->cat', 
					'$this->codebar', 
					'{$result['name']}',
					'now()'";
			$col = '`prod_name`, `prod_desc`, `weight`, `prod_quanti`, `alert`, `prod_sell`, `prod_buy`, `prod_cat`, `prod_cod`, `prod_img`, `add_date`';
			$this->insert('product',$col, $val);
			if($this->execute()){
				$result['status'] = 1;
				$result['id'] = $this->lastId();
				$result['msg'] = 'le produit a été ajouté';
			}else{
				$result['status'] = 0;
				$result['msg'] = 'dsl l\'opération a ete échoué';
			}
		}
		return $result;
	}

	private function updateDetailId($id, $prodid){
		$info = "`prod_id` = '$prodid'";
		$this->update("purchase_detail", $info , "detail_id", $id);
		$this->execute();
	}

	public function addNewProduct($detail){
		$result = $this->checkInputs(0);
		if($result['status'] == 1){
			$result = $this->insertProduct();
			if($detail != 0 && $result['status'] == 1){
				$this->updateDetailId($detail, $result['id']);
			}
		}
		return $result;
	}

	/***************************************************************************************************************************
	******************************************************** update old product ************************************************
	***************************************************************************************************************************/

	private function dealWithPic(){
		if(unlink('../uplaod/product/'.$this->oldpic)){
			$imageClass = new Image();
			$result = $imageClass->addImage($this->image, 'product');
		}else {
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a ete échoué';
		}
		return $result;
	}

	private function updatProduct($id, $image){
		$prod_info = "`prod_name` = '$this->name', 
						`prod_desc` = '$this->description', 
						`weight` = '$this->weight', 
						`prod_quanti` = '$this->quanti',
						`alert` = '$this->alert', 
						`prod_sell` = '$this->sell', 
						`prod_buy` = '$this->buy', 
						`prod_cat` = '$this->cat',
						`prod_cod` = '$this->codebar',
						`prod_img` = '$image'";

		$this->update("product", $prod_info , "prod_id", $id);
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = 'le produit a été modifie';
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a ete échoué';
		}
		return $result;
	}

	public function editProductInfo($id){
		$result = $this->checkInputs($id);
		if($result['status'] == 1){
			$result = $this->dealWithPic();
			if($result['status'] == 1){
				$image = $result['name'];
				$result = $this->updatProduct($id, $image);
			}
		}elseif($result['status'] == 2){
			$image = $this->oldpic;
			$result = $this->updatProduct($id, $image);
		}
		return $result;
	}

	/***************************************************************************************************************************
	*************************************************** search product functions ***********************************************
	***************************************************************************************************************************/

	public function searchProduct($target, $key){
		$col = array('prod_name', 'prod_desc', 'prod_cod');
		$column = $key >= sizeof($col) ? 'prod_name' : $col[$key];
		$result = $this->findElement('product', $column, $target);
		if($result['status'] == 0){
			$result['msg'] = 'Il n\'y a aucun produit avec ces spécifications';
		}
		return $result;
	}

	/***************************************************************************************************************************
	************************************************* discount product functions ***********************************************
	***************************************************************************************************************************/

	private function UpdatePrice($id, $oldprice, $newprice){
		$discount = (($oldprice - $newprice) * 100) / $oldprice;
		$info = "`old_price` = '$oldprice', `prod_sell` = '$newprice', `remise` = '$discount'";
		$this->update("product", $info , "prod_id", $id);
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = 'le produit a été remise';
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a été échoué';
		}
		return $result;
	}

	private function checkprices($price, $prod){
		if(empty($price)){
			$result['status'] = 0;
			$result['msg'] = 'SVP Entre Le Nouveau Prix';
		}elseif($prod['old_price'] > 0 && $prod['remise'] > 0){
			$result['status'] = 2;
		}else{
			$result['status'] = 1;
		}
		return $result;
	}

	public function discount($id, $price){
		$prod = $this->selectProduct($id);
		$result = $this->checkprices($price, $prod);
		if($result['status'] == 1){
			$result = $this->UpdatePrice($id, $prod['prod_sell'], $price);
		}elseif($result['status'] == 2){
			$result = $this->UpdatePrice($id, $prod['old_price'], $price);
		}
		return $result;
	}

	public function removeDiscount($id){
		$info = "`prod_sell` = `old_price`, `old_price` = '0', `remise` = '0'";
		$this->update("product", $info , "prod_id", $id);
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = 'La remise a été supprimée';
		}else{
			$result['status'] = 0;
			$result['msg'] = 'dsl l\'opération a été échoué';
		}
		return $result;
	}

	/***************************************************************************************************************************
	*************************************************** global product function ************************************************
	***************************************************************************************************************************/

	/* Select All products */
	public function selectProducts($others = null){
		$this->query('*','product',$others);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* Select All products */
	public function selectNewProducts(){
		$condition = " WHERE prod_id = '0' LIMIT 30";
		$this->query('*','purchase_detail', $condition);
		$this->execute();
		if($this->rowCount() > 0){
			$result = $this->fetchAll();
		}else{
			$result = 'Il n\'y a pas de nouveau produit';
		}
		return $result;
	}

	/* Select One product */
	public function selectProduct($id){
		$my_raquest = " WHERE prod_id = '$id'";
		$this->query('*','product',$my_raquest);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

	/* Select One product */
	public function selectProductByBarcode($code){
		$my_raquest = " WHERE prod_cod = '$code'";
		$this->query('*','product',$my_raquest);
		$this->execute();
		if($this->rowCount() == 1){
			$result = $this->fetch();
		}else{
			$result = 0;
		}
		return $result;
	}

	public function getStatistique(){
		$products = $this->selectProducts();
		$respons['all'] = sizeof($products);
		$respons['empty'] = 0;
		$respons['fully'] = 0;
		$respons['value'] = 0;
		foreach($products as $product){
			if($product['prod_quanti'] > 0){
				$respons['fully'] += 1;
				$respons['value'] += $product['prod_quanti']*$product['prod_buy'];
			}else {
				$respons['empty'] += 1;
			}
		}
		return $respons;
	}
}