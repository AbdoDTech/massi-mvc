<?php
/*get product info*/
if(isset($_POST['getInf'])) {

	include_once '../App/init.php';
	/* set id to variable */
	$id = $_POST['getInf'];
	/* Select One Product */
	$prod_info = $product->selectProduct($id);
	$cat_name = $category->selectCategory($prod_info['prod_cat']);
	$remise = $prod_info['remise'] > '0' ? $prod_info['remise'].'%' : 'Pas on Remise';
	/* include the info detaile */
	include_once '../inc/panels/product.panel.php';

/* add product to cart */
}elseif(isset($_POST['buy'])){

	include_once '../App/init.php';
	$id = $_POST['buy'];
	$qnt = $_POST['qnt'];
	$cart->setCartInfo($id, $qnt, $client_id);
	$respons = $cart->insertToCart();
	echo json_encode($respons);
	die();

/* remove product from cart */
}elseif(isset($_POST['debuy'])){

	include_once '../App/init.php';
	$id = $_POST['debuy'];
	$respons = $cart->deleteProdFromCart($client_id, $id);
	echo json_encode($respons);
	die();

/* add product to wich list */
}elseif(isset($_POST['love']) && is_numeric($_POST['love'])){

	include_once '../App/init.php';
	$id = $_POST['love'];
	$myList->setListInfo($id, $client_id);
	$respons = $myList->insertToList();
	echo json_encode($respons);
	die();

/* remove product from wishlist */
}elseif(isset($_POST['hate']) && is_numeric($_POST['hate'])){

	include_once '../App/init.php';
	$id = $_POST['hate'];
	$myList->setListInfo($id, $client_id);
	$respons = $myList->removeFromList();
	echo json_encode($respons);
	die();

}elseif(isset($_POST['selected']) && $_POST['selected'] == 'all'){

	include_once '../App/init.php';
	$respons['cart'] = $cart->getBuyedProducts($client_id);
	$respons['save'] = $myList->getsavedProducts($client_id);
	echo json_encode($respons);
	die();

}else{
	echo 'try later';
	exit();
}