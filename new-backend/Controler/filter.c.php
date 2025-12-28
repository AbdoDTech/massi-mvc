<?php
if(isset($_POST['conditions'])){
	/* include init file */
	include_once '../App/init.php';

	/* decode and set data into variable */
	$limit = BIGPAGE;
	$filter = json_decode($_POST['conditions'], true);

	/* building query */
	$query = '';
	foreach($filter as $arr){
		if($arr['type'] == 'search'){
			$goal = $arr['value'];
			$query = "WHERE (prod_name LIKE '%$goal%' OR prod_desc LIKE '%$goal%' OR `brand` LIKE '%$goal%') AND prod_quanti != 0";
		}elseif($arr['type'] == 'offer' || $arr['type'] == 'cat'){
			$query = "WHERE prod_quanti != 0";
		}elseif($arr['type'] == 'category'){
			$query .= " AND `prod_cat` = {$arr['value']}";
		}elseif($arr['type'] == 'brand'){
			$query .= " AND `brand` = '".$arr['value']."'";
		}
	}

	$ordering = " ORDER BY ";
	foreach($filter as $arr){
		if($arr['type'] == 'offer'){
			$query .= $ordering."`".$arr['value']."` DESC";
			$ordering = ', ';
		}elseif($arr['type'] == 'price'){
			$order = explode('-', $arr['value']);
			$query .= $ordering."`".$order[0]."` ".$order[1];
		}
	}

	$query .= " LIMIT $limit";

	/* select products and fetch it */
	$result = $product->selectProducts($query);
	if($result != 0){
		foreach($result as $product){
			include '../inc/panels/product-p.php';
		}
	}elseif($result == 0){
		echo 'il n\'y a aucun produit avec ce nom';
	}
	die();
	
}else {
	echo 'somthing went wrong';
}
?>