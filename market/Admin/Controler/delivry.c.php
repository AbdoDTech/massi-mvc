<?php
if(isset($_POST['cmd-dlv'])){
	include_once '../App/init.php';
	/* set id to variable */
	$id = $_POST['cmd-dlv'];
	/* Select One Client */
	$order_info = $orders->selectOrder($id);
	/* Check if the order not selected before */
	if($order_info['status'] == 'En Attente'){
		$set_dlv = $orders->updateTker($_SESSION['admin']['id'], 'Envoyé', $id);
		if($set_dlv === TRUE){
			$clientInf = $client->selectClient($order_info['client_id']);
			echo '<li class="ord show-map" data-ording="'.$id.'" id="rem-'.$id.'">
						<p>
							<span class="name">'.$clientInf['fname'].'</span> 
							<span class="number">0 '.$clientInf['phone_num'].'</span>
							<span class="fa fa-eye fa-lg colored icon"></span>
						</p>
						<p class="adress">'.$clientInf['adress'].'</p>
						<input type="hidden" id="" value="">
					</li>';
		}else{
			echo 'err esseyer plus tard';
		}
	}
}elseif(isset($_POST['cmd-code'])) {
	include_once '../App/init.php';
	$condition = $_POST['ord-id'] . " AND order_code = " . $_POST['cmd-code'] . "";
	$give_order = $orders->selectOrder($condition);
	if(is_array($give_order)){
		$set_dlv = $orders->orderDelivred($_SESSION['admin']['id'], 'livré', $_POST['ord-id']);
		if($set_dlv == TRUE){
			echo '<div class="scc-msg">
					<span class="close">OK La Command A èté livré</span>
					<span></span>
				  </div>';
		}else{
			echo '<div class="err-msg">
					<span class="close">OK La Command est n\'pas livré</span>
					<span></span>
				  </div>';
		}
	}else{
		echo '<div class="err-msg">
				<span class="close">C\'et Command N\'exist pas</span>
				<span></span>
			  </div>';
	}
}else {
	echo 'try another day you will understand';
}

?>