<?php
class Orders extends MysqliConnect {
/***********************************************************************************************************************************
********************************************************* order global functions ***************************************************
***********************************************************************************************************************************/
	/* Select All orders */
	public function selectOrders($others = null){
		$this->query('*','orders',$others);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* Select One order */
	public function selectOrder($id){
		$my_raquest = " WHERE order_id = '$id'";
		$this->query('*','orders',$my_raquest);
		$this->execute();
		$result = $this->fetch();
		return $result;
	}

	/*  */
	public function selectOrderProducts($id){
		$my_raquest = " WHERE order_id = '$id'";
		$this->query('*','order_detaile',$my_raquest);
		$this->execute();
		$result = $this->fetchAll();
		return $result;
	}

	/* Select All orders */
	public function selectOrdersCostum($others){
		$orders = $this->selectOrders($others);
		$result = array();
		foreach($orders as $order){
			$time = $this->timeAndEmail($order['client_id'], $order['order_date']);
			$info['email'] = $time['email'];
			$info['time'] = $time['time'];
			$info['status'] = $time['status'];
			$info['type'] = $order['order_type'];
			$info['price'] = $order['total_price'].'.00DA';
			$info['id'] = $order['order_id'];
			array_push($result, $info);
		}
		return $result;
	}

	private function timeAndEmail($id, $time){
		/* select user info */
		$condition = " WHERE user_id = '$id'";
		$this->query('*','users',$condition);
		$this->execute();
		$user = $this->fetch();
		$result['email'] = $user['email'];
		/* confirm user status */
		if($user['status'] == 0){
			$result['status'] = 'meh-o';
		}elseif($user['status'] == 1){
			$result['status'] = 'smile-o';
		}elseif($user['status'] == 2){
			$result['status'] = 'frown-o';
		}
		/* count time sens order */
		date_default_timezone_set("Africa/Algiers");
		$whene = time() - strtotime($time);
		if($whene <= 59){
			$result['time'] = $whene.' second'; 
		}elseif($whene > 60 && $whene <= 3600){
			$time = $whene / 60;
			$result['time'] = round($time).' min';
		}elseif($whene > 3600 && $whene < 86400){
			$time = $whene / 3600;
			$result['time'] = round($time).' heure';
		}else{
			$result['time'] = ' plus d\'un jour';
		}
		return $result;
	}

/***********************************************************************************************************************************
************************************************** start dealing with order functions **********************************************
***********************************************************************************************************************************/

	/* deal with new orders */
	public function dealWithNewOrder($id, $action, $admin){
		if($action == 'validat'){
			$result = $this->validatOrder($id, $admin);
		}elseif($action == 'refuse'){
			$result = $this->refuseOrder($id, $admin);
		}elseif($action == 'cancel'){
			$result = $this->refuseOrder($id, $admin);
		}elseif($action == 'report'){
			$result = $this->refuseOrder($id, $admin);
			$this->reportClient($result['client']);
		}else{
			$result['status'] = 0;
			$result['msg'] = 'l\'action demandée n\'a pas été reconnue';
		}
		return $result;
	}

	/* validate a new order */
	private function validatOrder($id, $admin){
		$valid_info = "`status` = 'En Attente', `admin_id` = '$admin'";
		$this->update("orders", $valid_info , "order_id", $id);
		if($this->execute()){
			$result['status'] = 1;
			$result['msg'] = 'Cette Commande a été approuvée';
			$result['print'] = 1;
			$_SESSION['online-sell']['global'] = $this->selectOrder($id);
			$_SESSION['online-sell']['detail'] = $this->selectOrderProducts($id);
		}else{
			$result['status'] = 0;
			$result['msg'] = 'l\'opération a été échoué';
		}
		return $result;
	}

	/* refuse a new order */
	private function refuseOrder($id, $admin){
		$order = $this->selectOrder($id);
		$details = $this->selectOrderProducts($id);
		$this->backProduct($details);
		$result = $this->transferRefusedOrder($order, $details, $admin);
		if($result['status'] == 1){
			$result = $this->deleteOrderAndDetail($id);
		}
		$result['client'] = $order['client_id'];
		return $result;
	}

	/* report a client */
	private function reportClient($id){
		$data = "`status` = '2'";
		$this->update("users", $data, "user_id", $id);
		$this->execute();
	}

	/* back product quantitie to product */
	private function backProduct($details){
		foreach($details as $detail){
			$id = $detail['prod_id'];
			$quanti = $detail['prod_quant'];
			$data = "`prod_quanti` = `prod_quanti` + '$quanti'";
			$this->update("product", $data, "prod_id", $id);
			$this->execute();
		}
	}

	/* transfer order and his detail to refused tabel */
	private function transferRefusedOrder($order, $details, $admin){
		$val = "'{$order['order_id']}', 
				'{$order['order_type']}', 
				'{$order['payment_type']}', 
				'{$order['order_date']}', 
				'{$order['order_code']}', 
				'{$order['client_id']}', 
				'$admin', 
				'{$order['total_price']}'";
		$col = "`order_id`, `order_type`, `payment_type`, `order_date`, `order_code`, `client_id`, `admin_id`, `total_price`";
		$this->insert("refused_orders", $col, $val);
		if($this->execute()){
			$newId = $this->lastId();
			foreach($details as $detail){
				$val = "'$newId', '{$detail['prod_quant']}', '{$detail['price']}', '{$detail['prod_id']}'";
				$col = "`order_id`, `quanti`, `price`, `prod_id`";
				$this->insert("refused_detail", $col, $val);
				$this->execute();
			}
			$result['status'] = 1;
		}else{
			$result['status'] = 0;
			$result['msg'] = 'l\'opération a été échoué';
		}
		return $result;
	}

	/* delete refused order from order table with his details */
	private function deleteOrderAndDetail($id){
		$this->delete('order_detaile', 'order_id', $id);
		if($this->execute()){
			$this->delete('orders', 'order_id', $id);
			if($this->execute()){
				$result['status'] = 1;
				$result['msg'] = 'Cette Commande a été refusé';
			}else{
				$result['status'] = 0;
				$result['msg'] = 'l\'opération a été échoué';
			}
		}else{
			$result['status'] = 0;
			$result['msg'] = 'l\'opération a été échoué';
		}
		return $result;
	}

	/***************************************************************************************************************************
	*************************************************** search orders functions ************************************************
	***************************************************************************************************************************/

	private function findClienId($value){
		$condition = " WHERE email LIKE '%$value%'";
		$this->query('user_id', 'users', $condition);
		$this->execute();
		if($this->rowCount() > 0){
			$result = $this->fetchAll();
		}else{
			$result = 0;
		}
		return $result;
	}

	public function searchOrder($target, $key){
		if($key == 2){
			$id = $this->findClienId($target);
			$target = $id['user_id'];
		}
		$column = array('order_code', 'order_id', 'client_id');
		$col = $key > sizeof($column) || empty($key) ? 'order_code' : $column[$key];
		$result = $this->findElement('orders', $col, $target);
		if($result['status'] == 0){
			$result['msg'] = 'Il n\'y a aucun command avec ces spécifications';
		}
		return $result;
	}

/***********************************************************************************************************************************
********************************************************* start delivry guy functions **********************************************
***********************************************************************************************************************************/

	public function updateTker($admin_id, $status, $order_id){
		$valid_info = "`status` = '$status', `delivry_guy` = '$admin_id'";
		$this->update("orders", $valid_info , "order_id", $order_id);
		if($this->execute()){
			return TRUE;
		}else{
			return FALSE;
		}
	}

	private function updateClientStatus($orderid){
		$order = $this->selectOrder($orderid);
		$id = $order['client_id'];
		$info = "`status` = 1, `num_orders` = `num_orders` + 1";
		$this->update("users", $info , "user_id", $id);
		$this->execute();
	}

	public function orderDelivred($admin_id, $status, $order_id){
		$valid_info = "`status` = '$status', `delivred_date` = now()";
		$this->update("orders", $valid_info , "order_id", $order_id);
		if($this->execute()){
			$this->updateClientStatus($order_id);
			return TRUE;
		}else{
			return FALSE;
		}
	}

/***********************************************************************************************************************************
********************************************************* start statistique functions **********************************************
***********************************************************************************************************************************/

	public function getStatistique($date){
		$condition = " WHERE order_date > '$date'";
		$order_status = $this->selectOrders($condition);
		$orders = $order_status;
		$respons['all'] = empty($orders) ? 0 : sizeof($orders);
		$respons['delivred'] = 0;
		$respons['waiting'] = 0;
		$respons['revenu'] = 0;
		if(!empty($orders)){
			foreach($orders as $order){
				if($order['status'] == 'livré'){
					$respons['delivred'] += 1;
					$respons['revenu'] += $order['total_price'];
				}else {
					$respons['waiting'] += 1;
				}
			}
		}
		return $respons;
	}
}