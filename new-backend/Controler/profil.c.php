<?php
if(isset($_POST['getstq']) && is_numeric($_POST['getstq'])){
	include_once '../App/init.php';
	/* set inputs to variables */
	$id = $client_id;
	$info = $_POST['getstq'];
	/* if target = 1 set date to one month befor */
	if($info == 1){
		$timer = time() - 2592000;
		$dates = date('y-m-d', $timer);
	/* if target = 3 set date to three month befor */
	}elseif($info == 3){
		$timer = time() - (2592000 * 3);
		$dates = date('y-m-d', $timer);
	/* if target = 6 set date to 6 month befor */
	}elseif($info == 6){
		$timer = time() - (2592000 * 6);
		$dates = date('y-m-d', $timer);
	/* if target = 1 set date to on year befor */
	}elseif($info == 12){
		$timer = time() - (2592000 * 12);
		$dates = date('y-m-d', $timer);
	/* if target missing set date to all the time */
	}else{
		$dates = '2019-01-01';
	}

	/* select statistique and send it back to user */
	if(isset($_POST['target']) && $_POST['target'] == 'orders'){
		$hOrders = $orders->orderHistory($id, $dates, 'LIMIT 10');
		include_once '../inc/panels/fetch-orders.php';
		die();
	}else{
		$sttstq = $profil->countOrders($id, $dates);
		echo json_encode($sttstq);
		die();
	}
	
}elseif(isset($_POST['getctn']) && is_string($_POST['getctn'])){
	include_once '../App/init.php';
	/* set inputs to variables */
	$id = $_SESSION['user']['id'];
	$target = $_POST['getctn'];
	$dates = '2019-01-01';
	/* select user statistics */
	$sttstq = $profil->countOrders($id, $dates);
	/* select client info */
	$user = $client->selectClient($id);
	/* select last 3 orders */
	$order = $orders->orderHistory($id, $dates, 'LIMIT 10');
	/* select current order info */
	$current = $profil->currentOrder($id);
	/* check if file exist and show him the page */
	if(file_exists('../profil/'.$target.'.php') == 1){
		$link = '../';
		include_once '../profil/'.$target.'.php';
	/* if file dosnt exist thene show home page */	
	}else{
		include_once '../profil/index.php';
	}
	die();

}elseif(isset($_POST['edit-prs-inf']) && is_string($_POST['edit-prs-inf']) && $_POST['edit-prs-inf'] == 'yes'){
	include_once '../App/init.php';
	$id = $_SESSION['user']['id'];
	/* if the goal is update all info */
	if(isset($_POST['edit-all'])){
		$authen->setupdatInfo($_POST['email'], $_POST['name'], $_POST['lname'], $_POST['birth'], $_POST['adress'], $_POST['phone'], $_POST['password']);
		$respons = $authen->updateUserInfo($id);
	/* if the goal is update password */
	}elseif(isset($_POST['edit-pass'])){
		$respons = $authen->changePass($_POST['npassword'], $_POST['npassword1'], $_POST['opassword'], $id);
	/* if a hacker try somthing */
	}else{
		$respons['status'] = 0;
		$respons['msg'] = 'get the fuck out of here';
	}
	echo json_encode($respons);
	die();

}elseif(isset($_POST['orderId']) && is_numeric($_POST['orderId'])){
	include_once '../App/init.php';
	$id = $_SESSION['user']['id'];
	$order = filter_var($_POST['orderId'], FILTER_SANITIZE_NUMBER_INT);
	/* select client info */
	$user = $client->selectClient($id);
	if(isset($_POST['details'])){
		$postvalue = base64_encode(serialize($_POST['details'])); 
		$hide = "<input type='hidden' name='prod-array' value='".$postvalue."'>";
	}else{ 
		$hide = '';
	}
	include '../inc/forms/order-old-cart-form.php';
	die();
	
}elseif(isset($_POST['order-id']) && is_numeric($_POST['order-id'])){
	/* set variabls and call classes */
	include_once '../App/init.php';
	$order = filter_var($_POST['order-id'], FILTER_SANITIZE_NUMBER_INT);
	$pass = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
	$type = filter_var($_POST['delivry'], FILTER_SANITIZE_STRING);
	$adress = filter_var($_POST['adress'], FILTER_SANITIZE_STRING);
	if(isset($_POST['prod-array'])){
		$detail = unserialize(base64_decode($_POST['prod-array']));
		$result = $orders->checkOldOrder($order, $pass, $type, $adress, $detail);
	}else{
		/* Check if The inputs Are Valide and execute the order */
		$result = $orders->checkOldOrder($order, $pass, $type, $adress);
	}
	echo json_encode($result);
	die();

}elseif(isset($_POST['editOrd']) && is_numeric($_POST['editOrd'])){
	include_once '../App/init.php';
	$order = filter_var($_POST['editOrd'], FILTER_SANITIZE_NUMBER_INT);
	/* select client info */
	$products = $orders->selectOrderDetails($order);
	include '../inc/forms/edit-cart-content-form.php';
	die();
	
}elseif(isset($_POST['seeOrder']) && is_numeric($_POST['seeOrder'])){
	include_once '../App/init.php';
	$id = filter_var($_POST['seeOrder'], FILTER_SANITIZE_NUMBER_INT);
	$products = $orders->selectOrderDetails($id);
	foreach($products as $product){
		include '../inc/panels/view-old-cart.php';
	}
	die();

}elseif(isset($_POST['pagginat'])){
/* pagination system */
    include_once '../App/init.php';
    /* select products */
    $page = $_POST['pagginat'];
    $order = $_POST['order'];
    $limit = 10;
    $offset = ($page - 1) * $limit;
    $dates = '2019-01-01';
    $cond = 'LIMIT '.$offset.', '.$limit;
	$hOrders = $orders->orderHistory($client_id, $dates, $cond);
	include_once '../inc/panels/fetch-orders.php';
	die();
}else{
	echo 'try again';
}
?>