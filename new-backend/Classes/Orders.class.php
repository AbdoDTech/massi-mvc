<?php

class Orders extends MysqliConnect {

	/* Select One order */
	public function selectOrder($id){
		$my_raquest = " WHERE `temp_client` = '$id'";
		$result = $this->select('*','temp_order', "rowCount", $my_raquest);		
		if($result > 0){
			$result = $this->fetch();
		}else{
			$result = 0;
		}
		return $result;
	}

	public function selectDetail($father){
		$my_raquest = ' WHERE detail_father = ' . $father . '';
		$result = $this->select('detail_id','temp_detail', "rowCount", $my_raquest);
		return $result;
	}

	private function selectElement($target, $table, $condition, $result){
		if($result == 'fetch' || $result == 'fetchAll'){
			$action = $result;
		}else{
			$action = 'rowCount';
		}
		$respons = $this->select($target, $table, $action, $condition);
		return $respons;
	}

	/***************************************************************** 
	**************** select an old order products ********************
	*****************************************************************/

	private function selecttheProduct($id){
		$condition = " WHERE prod_id = '$id'";
		$result = $this->select('*', 'product', 'fetch', $condition);
		return $result;
	}

	public function selectOrderDetails($orderid){
		$condition = " WHERE order_id = '$orderid'";
		$result = $this->select('*', 'order_detaile', 'fetchAll', $condition);
		$info = array();
		foreach ($result as $detail) {
			$name = $this->selecttheProduct($detail['prod_id']);
			$desc =  substr($name['prod_desc'], 0, 20);
			$prod['name'] = $name['prod_name'].': '.$desc.' ...';
			$prod['id'] = $detail['detaile_id'];
			$prod['qnt'] = $detail['prod_quant'];
			$prod['price'] = $detail['price'];
			$prod['img'] = $name['prod_img'];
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
		$condition = " WHERE detail_id = '$detailId'";
		$result = $this->select('*', 'temp_detail', 'rouwCount', $condition);
		if($result > 0){
			$info = $this->fetch();
			/* count the new price and update the detail price and quantitie */
			$newPrice = ($info['total_price'] / $info['detail_quanti']) * $detailQnt;
			$tempInfo = "`detail_quanti` = '$detailQnt', `total_price` = '$newPrice'";
			$result = $this->update("temp_detail", $tempInfo , "detail_id", $detailId);
			if($result == 0){
				/* count and update the father detail total price */
				$tempId = $info['detail_father'];
				$condition = " WHERE temp_id = '$tempId'";
				$fathinfo = $this->select('*', 'temp_order', 'fetch', $condition);
				$totalPrice = $newPrice - $info['total_price'];
				$lastPrice = $fathinfo['temp_price'] + $totalPrice;
				$tempInfo = "`temp_price` = '$lastPrice'";
				$this->update("temp_order", $tempInfo , "temp_id", $tempId);
				$respond = $this->select('*', 'temp_detail', 'fetch', " WHERE detail_id = '$detailId'");
			}
		}else{
			$respond['status'] = 1;
			$respond['msg'] = 'Il\'ya aucun produite avec si condition';
		}
		return $respond;
	}

	public function editCart($info){
		$respons = array();
		$content = array();
		foreach ($info as $prod){
			$result = $this->updateCart($prod['id'], $prod['qnt']);
			$condition = " WHERE prod_id = {$result['detail_prod']}";
			$result1 = $this->select('*', 'product', 'fetch', $condition);

			$desc = strlen($result1['prod_desc']) > 30 ? substr($result1['prod_desc'], 0, 28).'...' : $result1['prod_desc'];
			$htmlContent = '<div class="side-prod br-3 br-rd fx" data-id="'.$result['detail_id'].'">
                                <i class="fa fa-close fa-sm"></i>
                                <div class="side-prod--caption">
                                    <img src="Admin/uplaod/product/'.$result1['prod_img'].'" class="res-img">
                                </div>
                                <div class="side-prod--info">
                                    <span class="info-row side-prod--title">><strong>'.$result1['prod_name'].'</strong> </span>
                                    <span class="info-row side-prod--desc">><strong id="name">'.$desc.'</strong> </span>
                                    <span class="info-row side-prod--quanti">> Quantitie Commande : <span id="qnt">'.$result['detail_quanti'].'</span> Piece</span>
                                    <span class="info-row side-prod--price">> Prix Total : <span id="price">'.$result['total_price'].'</span> DA</span>
                                </div>
                            </div>';

			array_push($content, $htmlContent);
		}
		$orderId = $result['detail_father'];
		$condition = " WHERE temp_id = '$orderId'";
		$prices = $this->select('temp_price', 'temp_order', 'fetch', $condition);
		$respons['prices'] = $prices;
		$respons['content'] = $content;
		return $respons;
	}

	/***************************************************************** 
	**************** select client orders delivred *******************
	*****************************************************************/

	private function selectOrders($id, $dates, $limit){
		$condition = "WHERE client_id = '$id' AND delivred_date > '$dates' ".$limit;
		$result = $this->select('*', 'orders', 'fetchAll', $condition);
		return $result;
	}

	private function selectImages($ordid){
		$prods = $this->select('prod_id', 'order_detaile', 'fetchAll', "WHERE order_id = '$ordid' LIMIT 3");
		$images = array();
		foreach($prods as $prod){
			$img = $this->select('prod_img', 'product', 'fetch', "WHERE prod_id = {$prod['prod_id']}");
			array_push($images, $img['prod_img']);
		}
		return $images;
	}

	private function getAdmin($adminId){
		$admin = $this->select('admin_name', 'admins', 'fetch', "WHERE admin_id = '$adminId'");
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

	private function createOrderCode($type, $order){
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
        $prodOrd = $this->select('*', 'product', 'fetch', $condition);
        $newCount = $prodOrd['prod_ord'] + $prod['prod_quant'];
        $qnt = $prodOrd['prod_quanti'] - $prod['prod_quant'];
        $data = "prod_ord = '$newCount', prod_quanti = '$qnt'";
        $this->update("product", $data , "prod_id", $id);
    }

	private function reorderCart($order, $detail, $type, $price){
		$code = $this->createOrderCode($type, $order);
		$col = '`order_type`, `payment_type`, `order_date`, `order_code`, `client_id`, `status`, `total_price`';
		$data = "'$type', '{$order['payment_type']}', now(), '$code', '{$order['client_id']}', 'Nouveau', '$price'";
		$result = $this->insert('orders', $col, $data);
		if($result == 0){
			$last_id = $this->lastId();
        	$leng = sizeof($detail);
        	for($i = 0; $i < $leng; $i++) {
        		$prod = $detail[$i];
        		$detailInf = "{$prod['prod_quant']}, {$prod['price']}, '$last_id', {$prod['prod_id']}";
	        	$action = $this->insert('order_detaile', '`prod_quant`, `price`, `order_id`, `prod_id`', $detailInf);
	        	if($action == 0){
                	$this->updateProdOrders($prod);
            	}
            }
            $result = array('');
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
		$user = $this->select('*', 'users', 'fetch', $condition);
		if(!is_array($user) && empty($user['phone_num'])){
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
		}elseif($adress != $user['adress']){
			$data = "`adress` = '$adress'";
			$this->update('users' , $data , 'user_id', $id);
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
        	$details = $this->select('*', 'order_detaile', 'fetchAll', $condition);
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
    	$detail = $this->select('*', 'order_detaile', 'fetch', $condition);
    	$condition = "WHERE prod_id = {$detail['prod_id']}";
    	$product = $this->select('*', 'product', 'fetch', $condition);
    	return $product;
    }

    /* select a product quantitie */
    private function selectProdQuanti($prod){
        $prod = $this->select('*', 'product', 'fetch', "WHERE prod_id = '$prod'");
        return $prod;
    }

	private function countPrice($prod, $qnt){
		$condition = " WHERE prod_id = '$prod'";
		$prices = $this->select('prod_sell', 'product', 'fetch', $condition);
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
		$result = $this->select('*', 'orders', 'rowCount', $condition);
		if($result == 1){
			$order = $this->fetch();
			$result = $this->checkMyinput($orderid, $order['client_id'], $pass, $type, $adress, $detail);
			if($result['status'] == 1){
				if($detail == null){
					$condition = " WHERE order_id = '$orderid'";
					$alldetail = $this->select('*', 'order_detaile', 'fetchAll', $condition);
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
						$oldDetail = $this->select('*', 'order_detaile', 'fetch', $condition);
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
			$result = array('');
			$result['status'] = 0;
			$result['msg'] = 'Try later';
		}
		return $result;
	}

}