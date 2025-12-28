<?php

class Orders extends MysqliConnect {

	/* Select One order */
	public function selectOrder($id){
		$my_raquest = " WHERE `temp_client` = '$id'";
		$this->query('*','temp_order',$my_raquest);
		$this->execute();
		if($this->rowCount() > 0){
			$result = $this->fetch();
		}else{
			$result = 0;
		}
		return $result;
	}

	public function selectDetail($father){
		$my_raquest = ' WHERE detail_father = ' . $father . '';
		$this->query('detail_id','temp_detail',$my_raquest);
		$this->execute();
		$result = $this->rowCount();
		return $result;
	}

	private function selectElement($target, $table, $condition, $result){
		$this->query($target, $table, $condition);
		$this->execute();
		if($result == 'fetch'){
			$respons = $this->fetch();
		}elseif($result == 'fetchAll'){
			$respons = $this->fetchAll();
		}else{
			$respons = $this->rowCount();
		}
		return $respons;
	}

	/***************************************************************** 
	**************** select an old order products ********************
	*****************************************************************/

	private function selecttheProduct($id){
		$condition = " WHERE prod_id = '$id'";
		$result = $this->selectElement('prod_name, prod_desc', 'product', $condition, 'fetch');
		return $result;
	}

	public function selectOrderDetails($orderid){
		$condition = " WHERE order_id = '$orderid'";
		$result = $this->selectElement('*', 'order_detaile', $condition, 'fetchAll');
		$info = array();
		foreach ($result as $detail) {
			$name = $this->selecttheProduct($detail['prod_id']);
			$desc =  substr($name['prod_desc'], 0, 20);
			$prod['name'] = $name['prod_name'].': '.$desc.' ...';
			$prod['id'] = $detail['detaile_id'];
			$prod['qnt'] = $detail['prod_quant'];
			$prod['father'] = $orderid;
			array_push($info, $prod);
		}
		return $info;
	}

	/***************************************************************** 
	******************** update cart information *********************
	*****************************************************************/

	private function updateCart($detailId, $detailQnt){
		/* select detail info */
		$condition = ' WHERE detail_id = '.$detailId.'';
		$result = $this->selectElement('*', 'temp_detail', $condition, 'count');
		if($result > 0){
			$info = $this->fetch();
			/* count the new price and update the detail price and quantitie */
			$unitPrice = $info['total_price'] / $info['detail_quanti'];
			$newPrice = $unitPrice * $detailQnt;
			$tempInfo = "`detail_quanti` = '$detailQnt', `total_price` = '$newPrice'";
			$this->update("temp_detail", $tempInfo , "detail_id", $detailId);
			if($this->execute()){
				/* select detail new info */
				$condition = ' WHERE detail_id = '.$detailId.'';
				$newInfo = $this->selectElement('*', 'temp_detail', $condition, 'fetch');
				/* count and update the father detail total price */
				$tempId = $newInfo['detail_father'];
				$condition = " WHERE temp_id = '$tempId'";
				$fathinfo = $this->selectElement('*', 'temp_order', $condition, 'fetch');
				$totalPrice = $newInfo['total_price'] - $info['total_price'];
				$lastPrice = $fathinfo['temp_price'] + $totalPrice;
				$tempInfo = "`temp_price` = '$lastPrice'";
				$this->update("temp_order", $tempInfo , "temp_id", $tempId);
				$this->execute();
				$respond = $newInfo;
			}
		}else{
			$respond['msg'] = 'Il\'ya aucun produite avec si condition';
		}
		return $respond;
	}

	public function editCart($info){
		$respons = array();
		$content = array();
		foreach ($info as $prod){
			$result = $this->updateCart($prod['detailId'], $prod['qnt']);
			$condition = " WHERE prod_id = {$prod['id']}";
			$result1 = $this->selectElement('*', 'product', $condition, 'fetch');
			$htmlContent = '<div class="side-prod br br-rd" data-id="'.$result['detail_prod'].'">
				            <i class="fa fa-close fa-sm"></i>
				            <div class="side-prod--caption">
				                <img src="Admin/uplaod/product/'.$result1['prod_img'].'" class="squar-img">
				            </div>
				            <div class="side-prod--info">
				                <span class="text-left side-prod--title">><strong id="name"> '.$result1['prod_name'].'</strong> </span>
				                <span class="text-left side-prod--desc">> '.$result1['prod_desc'].'</span>
				                <span class="text-left side-prod--quanti">> Quantitie Commande : <span id="qnt">'.$result['detail_quanti'].'</span> Piece</span>
				                <span class="text-left side-prod--price">> Prix Total : <span id="price">'.$result['total_price'].'</span>.00DA</span>
                                <input class="real-id" type="hidden" value="'.$result['detail_id'].'" />
				            </div>
				        </div>';
			array_push($content, $htmlContent);
		}
		$orderId = $result['detail_father'];
		$condition = " WHERE temp_id = '$orderId'";
		$prices = $this->selectElement('temp_price', 'temp_order', $condition, 'fetch');
		$respons['prices'] = $prices;
		$respons['content'] = $content;
		return $respons;
	}

	/***************************************************************** 
	********************* select delivred orders *********************
	*****************************************************************/

	private function selectOrders($id, $dates, $limit){
		$condition = "WHERE (client_id = '$id' AND status = 'livré') AND (delivred_date > '$dates') ".$limit;
		$this->query('*', 'orders', $condition);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	private function selectImages($ordid){
		$this->query('prod_id', 'order_detaile', "WHERE order_id = '$ordid' LIMIT 3");
		$this->execute();
		$prods = $this->fetchAll();
		$images = array();
		foreach($prods as $prod){
			$this->query('prod_img', 'product', "WHERE prod_id = {$prod['prod_id']}");
			$this->execute();
			$img = $this->fetch();
			array_push($images, $img['prod_img']);
		}
		return $images;
	}

	private function getAdmin($adminId){
		$this->query('admin_name', 'admins', "WHERE admin_id = '$adminId'");
		$this->execute();
		$admin = $this->fetch();
		return $admin['admin_name'];
	}

	public function orderHistory($id, $dates, $limit){
		$orders = $this->selectOrders($id, $dates, $limit);
		$respons = array();
		$finalOrd = array();
		if($orders != 0){
			foreach($orders as $order){
				$finalOrd['order_id'] = $order['order_id'];
				$finalOrd['order_type'] = $order['order_type'];
				$finalOrd['payment_type'] = $order['payment_type'];
				$finalOrd['order_date'] = $order['order_date'];
				$finalOrd['delivred_date'] = $order['delivred_date'];
				$finalOrd['admin_name'] = $this->getAdmin($order['admin_id']);
				$finalOrd['total_price'] = $order['total_price'];
				$finalOrd['images'] = $this->selectImages($order['order_id']);
				array_push($respons, $finalOrd);
			}
		}else{
			$respons = 0;
		}
		return $respons;
	}

	/***************************************************************** 
	******************** order an old cart again *********************
	*****************************************************************/

	private function preparInputs($type, $order){
		/* generate the code */
    	$ordcod = $type == 'Express' ? '01' : '02';
		$randnum = mt_rand(100000, 999999);
		$code = $ordcod . $randnum;
		/* count the order price with delivry */
		return $code;
	}

	private function updateProdOrders($prod){
        $id = $prod['prod_id'];
        $condition = " WHERE prod_id = '$id'";
        $this->query('*', 'product', $condition);
        $this->execute();
        $prodOrd = $this->fetch();
        $newCount = $prodOrd['prod_ord'] + $prod['prod_quant'];
        $qnt = $prodOrd['prod_quanti'] - $prod['prod_quant'];
        $data = "prod_ord = '$newCount', prod_quanti = '$qnt'";
        $this->update("product", $data , "prod_id", $id);
        $this->execute();
    }

	private function reorderCart($order, $detail, $type, $price){
		$code = $this->preparInputs($type, $order);
		$pay = $order['payment_type'];
		$col = '`order_type`, `payment_type`, `order_date`, `order_code`, `client_id`, `status`, `total_price`';
		$data = "'$type', '$pay', now(), '$code', {$order['client_id']}, 'Nouveau', '$price'";
		$this->insert('orders', $col, $data);
		if($this->execute()){
			$last_id = $this->lastId();
        	$leng = sizeof($detail);
        	for($i = 0; $i < $leng; $i++) {
        		$prod = $detail[$i];
        		$detailInf = "{$prod['prod_quant']}, {$prod['price']}, '$last_id', {$prod['prod_id']}";
	        	$this->insert('order_detaile', '`prod_quant`, `price`, `order_id`, `prod_id`', $detailInf);
	        	if($this->execute()){
                	$this->updateProdOrders($prod);
            	}
            }
            $result['code'] = 'Votre Code de livraison "** '.$code.' **"';
            $result['msg'] = '<p>votre commande a été sauvegardée vous recevrez une notification lorsqu\'elle aura accepté merci<p/>';
			$result['status'] = 1;
			
		}else{
			$result['msg'] = 'Erorre Ressayer Plus Tard';
			$result['status'] = 0;
		}
		return $result;
	}

	private function checkMyinput($orderid, $id, $pass, $type, $adress, $edited_detail){
		$prodCheck = $this->checkifProdExist($orderid, $edited_detail);
		$result = array();
		$hashPass = md5(sha1($pass));
		$condition = " WHERE user_id = '$id' AND user_pass = '$hashPass'";
		$user = $this->selectElement('*', 'users', $condition, 'count');
		if($user != 1){
			$result['status'] = 0;
			$result['msg'] = 'Le mot de passe que vous avez entré est incorrect';
		}elseif($type != 'Standard' && $type != 'Express'){
			$result['status'] = 0;
			$result['msg'] = 'Confimre Le Type De Livraison';
		}elseif(empty($adress)){
			$result['status'] = 0;
			$result['msg'] = 'Svp Entrer Votre Adress';
		}elseif(!empty($prodCheck['error'])){
			$prd = implode(' , ', $prodCheck['error']);
			$result['msg'] = 'Désolé, ces produits </br>('.$prd.')</br> ne sont pas disponibles';
			$result['status'] = 0;
		}elseif($prodCheck['price'] < 1000){
			$result['msg'] = 'Désolé, vous ne pouvez pas commander un panier ne dépassant pas 1000.00DA';
			$result['status'] = 0;
		}elseif($adress != $user['adress']){
			$data = "`adress` = '$adress'";
			$this->update('users' , $data , 'user_id', $id);
			$this->execute();
			$result['status'] = 1;
		}else {
			$result['status'] = 1;
		}
		return $result;
	}

	/* check if product empty */
    private function checkifProdExist($id, $edited_detail){
        if($edited_detail == null){
        	$condition = "WHERE order_id = $id";
        	$details = $this->selectElement('*', 'order_detaile', $condition, 'fetchAll');
	        $error = array();
	        $price = 0;
	        foreach ($details as $detail) {
	            $prod = $this->selectProdQuanti($detail['prod_id']);
	            $d_qnt = $detail['prod_quant'];
	            $p_qnt = $prod['prod_quanti'];
	            $price += $detail['prod_quant'] * $prod['prod_sell'];
	            if($d_qnt > $p_qnt){
	                $result = $prod['prod_desc'];
	                array_push($error, $result);
	            }
	        }
        }else{
            $details = $edited_detail;
            $error = array();
	        $price = 0;
	        foreach ($details as $detail) {
	            $prod = $this->selectMyProdId($detail['id']);
	            $d_qnt = $detail['qnt'];
	            $p_qnt = $prod['prod_quanti'];
	            $price += $detail['qnt'] * $prod['prod_sell'];
	            if($d_qnt > $p_qnt){
	                $result = $prod['prod_desc'];
	                array_push($error, $result);
	            }
	        }
        }
        $respons['error'] = $error;
        $respons['price'] = $price;
        return $respons;
    }

    /* product id */
    private function selectMyProdId($id){
    	$condition = "WHERE detaile_id = '$id'";
    	$detail = $this->selectElement('*', 'order_detaile', $condition, 'fetch');
    	$condition = "WHERE prod_id = {$detail['prod_id']}";
    	$product = $this->selectElement('*', 'product', $condition, 'fetch');
    	return $product;
    }

    /* select a product quantitie */
    private function selectProdQuanti($prod){
        $this->query('*', 'product', "WHERE prod_id = '$prod'");
        $this->execute();
        $prod = $this->fetch();
        return $prod;
    }

	private function countPrice($prod, $qnt){
		$condition = " WHERE prod_id = '$prod'";
		$prices = $this->selectElement('prod_sell', 'product', $condition, 'fetch');
		$price = $prices['prod_sell'] * $qnt;
		return $price;
	}

	private function changeEvryProdPrice($alldetail, $type){
		$lng = sizeof($alldetail);
		$price = 0;
		for($x = 0; $x < $lng; $x++){
			$ldetail = $alldetail[$x];
			$prod = $this->selectProdQuanti($ldetail['prod_id']);
			$prodprice = $prod['prod_sell'] * $ldetail['prod_quant'];
			$alldetail[$x]['price'] = $prodprice;
			$price += $prodprice;
		}
		$respons['prods'] = $alldetail;
		$delvry = $type == 'Standard' ? 200 : 300;
		$respons['price'] = $price + $delvry;
		return $respons;
	}

	public function checkOldOrder($orderid, $pass, $type, $adress, $detail = null){
		$condition = " WHERE order_id = '$orderid'";
		$result = $this->selectElement('*', 'orders', $condition, 'count');
		if($result == 1){
			$order = $this->fetch();
			$result = $this->checkMyinput($orderid, $order['client_id'], $pass, $type, $adress, $detail);
			if($result['status'] == 1){
				if($detail == null){
					$condition = " WHERE order_id = '$orderid'";
					$alldetail = $this->selectElement('*', 'order_detaile', $condition, 'fetchAll');
					$rest = $this->changeEvryProdPrice($alldetail, $type);
					$detail = $rest['prods'];
					$price = $rest['price'];
				}else{
					$volum = sizeof($detail);
					$next = array();
					$prices = 0;
					for ($i = 0; $i < $volum; $i++) {
						$det = $detail[$i]['id'];
						$condition = " WHERE detaile_id = '$det'";
						$oldDetail = $this->selectElement('*', 'order_detaile', $condition, 'fetch');
						$newDetail['prod_quant'] = $detail[$i]['qnt'];
						$newDetail['prod_id'] = $oldDetail['prod_id'];
						$newDetail['price'] = $this->countPrice($newDetail['prod_id'], $newDetail['prod_quant']);
						$prices += $newDetail['price'];
						array_push($next, $newDetail);
					}
					$delv = $type == 'Standard' ? 200 : 300;
					$price = $prices + $delv;
					$detail = $next;
				}
				$result = $this->reorderCart($order, $detail, $type, $price);
			}
		}else{
			$result['status'] = 0;
			$result['msg'] = 'Try later';
		}
		return $result;
	}

}