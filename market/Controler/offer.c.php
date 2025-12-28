<?php
if(isset($_POST['getSort']) && is_string($_POST['getSort'])){
	include_once '../App/init.php';
	$target = filter_var($_POST['getSort'], FILTER_SANITIZE_STRING);
	$target = explode(' ', $target);
	$sort = $target[1];
	if($target[0] == 'prod_sell'){
		$condition = " WHERE prod_quanti > 0 ORDER BY ".$target[0]." ".$sort." LIMIT ".BIGPAGE;
		$respons = $product->selectProducts($condition);
	}elseif($target[0] == 'remise'){
		$condition = " WHERE prod_quanti > 0 ORDER BY ".$target[0]." ".$sort." $sort LIMIT ".BIGPAGE;
		$respons = $product->selectProducts($condition);
	}elseif($target[0] == 'prod_name'){
		$condition = " WHERE prod_quanti > 0 ORDER BY ".$target[0]." ".$sort." $sort LIMIT ".BIGPAGE;
		$respons = $product->selectProducts($condition);
	}else{
		$condition = " WHERE prod_quanti > 0 ORDER BY prod_ord DESC LIMIT ".BIGPAGE;
		$respons = $product->selectProducts($condition);
	}
	include_once '../inc/panels/products.panel.php';

}elseif(isset($_POST['pagginat'])){
/* pagination system */
    include_once '../App/init.php';
    /* select products */
    $page = $_POST['pagginat'];
    $target = $_POST['title'];
    $limit = BIGPAGE;
    $offset = ($page - 1) * $limit;
    $condition = ' ORDER BY '.$target.' LIMIT '.$offset.', '.$limit;
    $respons = $product->selectProducts($condition);
    /* include files */
    include_once '../inc/panels/products.panel.php';
    die();
}else{
	echo '';
}