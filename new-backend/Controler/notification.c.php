<?php
if(isset($_POST['user'])) {
	include_once '../App/init.php';
	$prods = $cart->fetchNotification($client_id);
	
	if($prods['status'] === 1){
		$result = $prods['rsp'];
		include_once '../inc/panels/cart.panel.php';
	}else {
		echo $prods['rsp'];
	}
}elseif(isset($_POST['delPrd'])){
	include_once '../App/init.php';
	$id = filter_var($_POST['delPrd'], FILTER_SANITIZE_STRING);
	$respons = $cart->deleteProdFromCart($client_id, $id);
	echo json_encode($respons);
}else {
	echo 'is not defined';
}

?>