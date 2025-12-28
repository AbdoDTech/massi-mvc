<?php

class Profil extends MysqliConnect {
	/* statistique info of user */
	private function selectOrdersInfo($client, $status, $dates) {
		$condition = " WHERE (client_id = '$client' AND status = '$status') AND (delivred_date BETWEEN '$dates' AND now())";
		$count = $this->select('*', 'orders', 'rowCount', $condition);
		if($count > 0){
			$order = $this->fetchAll();
			$totPrice = 0;
			$prodCount = 0;
			foreach ($order as $ord) {
				$condition = " WHERE order_id = {$ord['order_id']}";
				$conter = $this->select('*', 'order_detaile', 'rowCount', $condition);
				$prodCount += $conter;
				$totPrice += $ord['total_price'];
			}
		}elseif($count == 0){
			$totPrice = 0;
			$prodCount = 0;
		}
		$result['order'] = $count;
		$result['price'] = $totPrice;
		$result['prods'] = $prodCount;
		return $result;
	}

	private function selectLikedProd($client){
		$condition = "WHERE list_client = '$client'";
		$prod_love = $this->select('list_id', 'wish_list', 'fetch', $condition);
		$prod = $prod_love == 0 ? 0 : $prod_love['list_id'];
		$condition = "WHERE list_id = '$prod'";
		$respons = $this->select('*', 'list_prods', 'rowCount',$condition);
		return $respons;
	}

	public function countOrders($client, $dates) {
		$respons = $this->selectOrdersInfo($client, 'livré', $dates);
		$respons['likes'] = $this->selectLikedProd($client);
		return $respons;
	}

	/* last Three order */
	private function selectOrderinf($orders){
		$result = array();
		$loop =  sizeof($orders);
		for ($i=0; $i < $loop; $i++) {
			$respons = array();
			/* get the name of the admin */
			$admin = $orders[$i]['admin_id'];
			$condition = " WHERE admin_id = '$admin'";
			$adminName = $this->select('admin_name', 'admins', 'fetch',$condition);
			$respons['admin'] = $adminName['admin_name'];
			/* count number of products */
			$order = $orders[$i]['order_id'];
			$condition = " WHERE order_id = '$order'";
			$respons['prods'] = $this->select('*', 'order_detaile', 'rowCount',$condition);
			/* get the rest of info */
			$respons['type'] = $orders[$i]['order_type'];
			$respons['c-date'] = $orders[$i]['order_date'];
			$respons['d-date'] = $orders[$i]['delivred_date'];
			$respons['price'] = $orders[$i]['total_price'];
			/* push into array */
			array_push($result, $respons);
		}
		return $result;
	}

	public function selectAllOrders($client){
		$condition = " WHERE client_id = '$client' AND status = 'livré' ORDER BY delivred_date DESC LIMIT 3";
		$orders = $this->select('*', 'orders', 'fetchAll',$condition);
		$result = $this->selectOrderinf($orders);
		return $result;
	}

	/* current orders functions */
	private function selectCurrentOrder($client){
		$condition = "WHERE (client_id = '$client') AND (status = 'Envoyé' OR status = 'Nouveau' OR status = 'En Attente') LIMIT 1";
		$result = $this->select('*', 'orders', 'rowCount',$condition);
		if($result == 1){
			$order['content'] = $this->fetch();
			$order['status'] = 1;
		}else{
			$order['msg'] = 'vous n\'avez pas de commande en cours';
			$order['status'] = 0;
		}
		return $order;
	}

	private function countCurrentOrderProd($orderId){
		$condition = " WHERE order_id = '$orderId'";
		$prod = $this->select('*', 'order_detaile', 'rowCount',$condition);
		return $prod;
	}

	public function currentOrder($client){
		$result = $this->selectCurrentOrder($client);
		if($result['status'] == 1){
			$respons['order'] = $result['content'];
			$respons['prods'] = $this->countCurrentOrderProd($respons['order']['order_id']);
			$respons['status'] = 1;
		}else{
			$respons['order'] = $result['msg'];
			$respons['status'] = 0;
		}
		
		return $respons;
	}
}