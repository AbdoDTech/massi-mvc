<?php
class Sells extends MysqliConnect {

/***************************************************************************************************************************
******************************************************** insert new sell ***************************************************
***************************************************************************************************************************/
	private $products;

	public function setSellInfo($products){
		$this->products = $products;
	}

	private function selectProduct($id, $qnt){
		$condition = "WHERE prod_id = '$id'";
		$this->query('*', 'product', $condition);
		$this->execute();
		$prod = $this->fetch();
		$result['price'] = $prod['prod_sell'] * $qnt;
		$result['name'] = $prod['prod_desc'];
		return $result;
	}

	private function createSellInfo(){
		$price = 0;
		foreach ($this->products as $product) {
			$prod = $this->selectProduct($product['id'], $product['qnt']);
			$price += $prod['price'];
		}
		$result['price'] = $price;
		$result['number'] = mt_rand(100000, 999999);
		$result['admin'] = $_SESSION['admin']['real_name'];
		$result['time'] = date("Y-m-d h:i:sa", time());
		return $result;
	}

	private function insertSell(){
		$info = $this->createSellInfo();
		$val = "{$info['number']}, {$info['price']}, '{$info['admin']}', now()";
		$col = '`Number`, `price`, `admin`, `sell_date`';
		$this->insert('sells',$col, $val);
		if($this->execute()){
			$result['status'] = 1;
			$result['sell_id'] = $this->lastId();
			$result['msg'] = 'La Commande A ete sauvgarde</br> Prix Total => '.$info['price'].'.00DA';
			/* creat info for invoice */
			$result['info'] = $info;
		}else{
			$result['status'] = 0;
			$result['msg'] = 'l\'opération a été échoué';
		}
		return $result;
	}

	/* back product quantitie to product */
	private function decrimProduct($id, $qnt){
		$data = "`prod_quanti` = `prod_quanti` - '$qnt'";
		$this->update("product", $data, "prod_id", $id);
		$this->execute();
	}

	private function insertSellDetail($sell_id){
		$allProd = array();
		foreach ($this->products as $product) {
			$p = $this->selectProduct($product['id'], $product['qnt']);
			$price = $p['price'];
			$val = "'$sell_id', {$product['id']}, {$product['qnt']}, '$price'";
			$col = '`sell_id`, `prod_id`, `quantite`, `price`';
			$this->insert('sell_detail',$col, $val);
			$this->execute();
			$this->decrimProduct($product['id'], $product['qnt']);
			/* invoice info */
			$prod['name'] = $p['name'];
			$prod['qnt'] = $product['qnt'];
			$prod['unit'] = $price / $product['qnt'];
			$prod['price'] = $price;
			array_push($allProd, $prod);
		}
		return $allProd;
	}

	public function addNewSell(){
		$result = $this->insertSell();
		if($result['status'] == 1){
			$detail = $this->insertSellDetail($result['sell_id']);
			$_SESSION['invoice'] = ['global' => $result['info'], 'detail' => $detail];
		}
		return $result;
	}

/***********************************************************************************************************************************
********************************************************* order global functions ***************************************************
***********************************************************************************************************************************/
	/* Select All sells */
	public function selectSells($others = null){
		$this->query('*','sells',$others);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* get sell detail */
	public function selectSellProducts($id){
		$my_raquest = " WHERE sell_id = '$id'";
		$this->query('*','sell_detail',$my_raquest);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* select sell info */
	public function selectSell($id){
		$my_raquest = " WHERE sell_id = '$id'";
		$this->query('*','sells',$my_raquest);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

	/***************************************************************************************************************************
	*************************************************** search sells functions *************************************************
	***************************************************************************************************************************/

	public function searchSell($target, $key){
		$result = $this->findElement('sells', 'number', $target);
		if($result['status'] == 0){
			$result['msg'] = 'Il n\'y a aucun command avec ces spécifications';
		}
		return $result;
	}

/***********************************************************************************************************************************
********************************************************* start statistique functions **********************************************
***********************************************************************************************************************************/

	public function getStatistique($date){
		$condition = " WHERE sell_date > '$date'";
		$sells = $this->selectSells($condition);
		$respons['all'] = empty($sells) ? 0 : sizeof($sells);
		$respons['prods'] = 0;
		$respons['revenu'] = 0;
		if(!empty($sells)){
			foreach($sells as $sell){
				$prod = $this->selectSellProducts($sell['sell_id']);
				$respons['prods'] += sizeof($prod);
				$respons['revenu'] += $sell['price'];
			}
		}
		return $respons;
	}
}