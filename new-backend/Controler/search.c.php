<?php
if(isset($_POST['getSort']) && is_string($_POST['getSort']) && is_string($_POST['variable'])){
	include_once '../App/init.php';
	$sorting = filter_var($_POST['getSort'], FILTER_SANITIZE_STRING);
	$target = filter_var($_POST['variable'], FILTER_SANITIZE_STRING);
	
	$query = " WHERE (prod_name LIKE '%$target%' OR prod_desc LIKE '%$target%') AND prod_quanti != 0";
	$respons = $product->selctProdBySorting($sorting, $query, BIGPAGE);
	include_once '../inc/panels/products.panel.php';
	
}elseif(isset($_POST['pagginat'])){
/* pagination system */
    include_once '../App/init.php';
    /* select products */
    $page = $_POST['pagginat'];
    $target = $_POST['title'];
    $order = $_POST['order'];
    $limit = BIGPAGE;
    $offset = ($page - 1) * $limit;
  	$condition = " WHERE (prod_name LIKE '%$target%' OR prod_desc LIKE '%$target%') AND prod_quanti != 0 ORDER BY ".$order." LIMIT ".$offset.", ".$limit;
    $respons = $product->selectProducts($condition);
    /* include files */
    include_once '../inc/panels/products.panel.php';
    die();
}elseif(){

}else {
	echo 'fuck you';
}