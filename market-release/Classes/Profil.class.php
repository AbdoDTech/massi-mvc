<?php

class Profil extends MysqliConnect {
	/* statistique info of user */
	private function selectOrdersInfo($client, $status, $dates) {
		$condition = " WHERE (client_id = '$client' AND status = '$status') AND 
							 (delivred_date BETWEEN '$dates' AND now())";
		$this->selectOrder($condition);
		$count = $this->rowCount();
		$result['order'] = $count;
		if($count > 0){
			$order = $this->fetchAll();
			$totPrice = 0;
			$prodCount = 0;
			foreach ($order as $ord) {
				$condition = " WHERE order_id = {$ord['order_id']}";
				$this->query('*', 'order_detaile', $condition);
				$this->execute();
				$prodCount += $this->rowCount();
				$totPrice += $ord['total_price'];
			}
		}elseif($count == 0){
			$totPrice = 0;
			$prodCount = 0;
		}
		$result['price'] = $totPrice;
		$result['prods'] = $prodCount;
		return $result;
	}

	private function selectLikedProd($client){
		$condition = "WHERE list_client = '$client'";
		$this->query('list_id', 'wish_list', $condition);
		$this->execute();
		if($this->rowCount() > 0){
			$prod_love = $this->fetch();
			$prod = $prod_love['list_id'];
			$condition = "WHERE list_id = '$prod'";
			$this->query('*', 'list_prods', $condition);
			if($this->execute()){
				$respons = $this->rowCount();
			}else{
				$respons = 0;
			}
		}else{
			$respons = 0;
		}		
		return $respons;
	}

	public function countOrders($client, $dates) {
		$respons = $this->selectOrdersInfo($client, 'livré', $dates);
		$respons['likes'] = $this->selectLikedProd($client);
		return $respons;
	}

	private function selectOrder($condition){
		$this->query('*', 'orders', $condition);
		$this->execute();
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
			$this->query('admin_name', 'admins', $condition);
			$this->execute();
			$adminName = $this->fetch();
			$respons['admin'] = $adminName['admin_name'];
			/* count number of products */
			$order = $orders[$i]['order_id'];
			$condition = " WHERE order_id = '$order'";
			$this->query('*', 'order_detaile', $condition);
			$this->execute();
			$respons['prods'] = $this->rowCount();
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
		$this->selectOrder($condition);
		$orders = $this->fetchAll();
		$result = $this->selectOrderinf($orders);
		return $result;
	}

	/* current orders functions */
	private function selectCurrentOrder($client){
		$condition = "WHERE (client_id = '$client') AND (status = 'Envoyé' OR status = 'Nouveau' OR status = 'En Attente') LIMIT 1";
		$this->selectOrder($condition);
		if($this->rowCount() > 0){
			$order['content'] = $this->fetch();
			$order['status'] = 1;
		}else{
			$order['msg'] = '<h4>vous n\'avez pas de commande en cours</h4>';
			$order['status'] = 0;
		}
		return $order;
	}

	private function countCurrentOrderProd($orderId){
		$condition = " WHERE order_id = '$orderId'";
		$this->query('*', 'order_detaile', $condition);
		$this->execute();
		$prod = $this->rowCount();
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