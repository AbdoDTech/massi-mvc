<?php

if(isset($_POST['getProd']) && is_numeric($_POST['getProd'])){
	include_once '../App/init.php';
	$id = intval($_POST['getProd']);
	/* check if the category requsted is a father category */
	$condition = " WHERE cat_id = ".$id." AND cat_level = 1";
	$check_cat = $category->selectCatChildren($condition);
	
	if($check_cat > 0){
		/* get catgory info */
		$others = " WHERE prod_cat = ".$id." AND prod_quanti != 0 LIMIT ".PERPAGE;
		$respons = $product->selectProducts($others);
		$category->addNewCatView($id);
		/* get pagination info */
		$pager = 'category';
		$order = "prod_quanti DESC";
		$prods = $product->selectProducts(" WHERE prod_cat = ".$id." AND prod_quanti != 0");
		$pages = ceil(sizeof($prods) / PERPAGE);
		$target = $id;
		/* include html files */
		include_once '../inc/panels/products.panel.php';
        if(sizeof($prods) > 15){
            include_once '../inc/panels/pagination.panel.php';
        }
		die();
	}else {
		echo 'dont try';
		die();
	}

}elseif(isset($_POST['getSort']) && is_string($_POST['getSort']) && is_numeric($_POST['variable'])){
	include_once '../App/init.php';
	$sorting = filter_var($_POST['getSort'], FILTER_SANITIZE_STRING);
	$cat = intval($_POST['variable']);
	$condition = " WHERE cat_id = ".$cat." AND cat_level = 1";
	$check_cat = $category->selectCatChildren($condition);

	if($check_cat > 0){
		/* get products to show */
		$query = " WHERE prod_cat = ".$cat." AND prod_quanti > 0";
		$respons = $product->selctProdBySorting($sorting, $query, PERPAGE);
		/* get pagination info */
		$pager = 'category';
		$order = $sorting == 'best sell' ? 'prod_ord' : $sorting ;
		$prods = $product->selectProducts(" WHERE prod_cat = ".$cat." AND prod_quanti > 0");
		$pages = ceil(sizeof($prods) / PERPAGE);
		$target = $cat;
		/* include html files */
		include_once '../inc/panels/products.panel.php';
        if(sizeof($prods) > 15){
            include_once '../inc/panels/pagination.panel.php';
        }
	}else {
		echo 'There is no category with this id';
	}
	die();

}elseif(isset($_POST['pagginat'])){
/* pagination system */
    include_once '../App/init.php';
    /* select products */
    $page = $_POST['pagginat'];
    $target = $_POST['title'];
    $order = $_POST['order'];
    $limit = PERPAGE;
    $offset = ($page - 1) * $limit;
    $condition = ' WHERE prod_cat = '.$target.' ORDER BY '.$order.' LIMIT '.$offset.', '.$limit;
    $respons = $product->selectProducts($condition);
    /* pagination info */
	$pager = 'category';
    $condition = ' WHERE prod_cat = '.$target.' ORDER BY '.$order;
    $prods = $product->selectProducts($condition);
    $pages = ceil(sizeof($prods) / PERPAGE);
    /* include files */
    include_once '../inc/panels/products.panel.php';
    if(sizeof($prods) > 15){
        include_once '../inc/panels/pagination.panel.php';
    }
    die();
    
}else {
	echo 'don\'t try';
	die();
}

?>