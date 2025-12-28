<?php

if(isset($_POST['email']) && isset($_POST['password']) && is_string($_POST['email'])){
	include_once '../App/init.php';
	$payment->setPaymentInfo($_POST['name'], 
							$_POST['email'], 
							$_POST['password'], 
							$_POST['phone'], 
							$_POST['adress'], 
							$_POST['pay'], 
							$_POST['delivry']);
	
	$result = $payment->checkClientStatus($client_id);
	echo json_encode($result);
	die();
}elseif(isset($_POST['prod'])){
	include_once '../App/init.php';
	$products = $_POST['prod'];
	include_once '../inc/forms/edit-cart-content-form.php';
	die();
}elseif(isset($_POST['info'])){
	include_once '../App/init.php';
	$data = $_POST['info'];
	$respons = $orders->editCart($data);
	echo json_encode($respons);
	die();
}elseif($_POST['target'] && $_POST['target'] == 'new-products'){
	include_once '../App/init.php';
	$condition = " WHERE prod_quanti != 0 ORDER BY RAND() LIMIT 6";
    $respons = $product->selectProducts($condition);
	include_once '../inc/panels/products.panel.php';
	die();
}