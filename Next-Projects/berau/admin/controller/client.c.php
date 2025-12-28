<?php
/* Daynamic Ajax Form */
if(isset($_POST['form_type']) && isset($_POST['form_number']) && is_numeric($_POST['form_number'])){

	/* Include Initialize Fille */
	include_once '../app/init.php';
	$type = $_POST['form_type'];
	$number = $_POST['form_number'];

	for ($i=1; $i <= $number; $i++) { 

		include '../pages/client/forms/client'.$type.'.f.php';
		
	}
/* Daynamic Ajax Form */
}elseif(isset($_POST['searchMob']) && is_array($_POST['searchMob'])){

	/* Include Initialize Fille */
	include_once '../app/init.php';

	/* Fetch Array Values To Variables */
	$catsearch = $_POST['searchMob']['cate'];

	/* Set Search Condition In variable */
	$condition = "WHERE cat_id = '{$catsearch}'";

	/* Set Search Result In Variabl */
	$searchresult = $resources->selectResourcesMateriel('materiel', $condition);

	/* Fetch Search Result */
	foreach($searchresult as $result){
		include '../pages/client/forms/search.php';
	}

}elseif(isset($_POST['searchImo']) && is_array($_POST['searchImo'])){

	/* Include Initialize Fille */
	include_once '../app/init.php';

	/* Fetch Array Values To Variables */
	$catsearch = $_POST['searchImo']['cat'];

	/* Set Search Condition In variable */
	$condition = "WHERE cat_id = '{$catsearch}'";

	/* Set Search Result In Variabl */
	$searchresult = $resources->selectResourcesMateriel('imobilier', $condition);

	/* Fetch Search Result */
	foreach($searchresult as $result){
		include '../pages/client/forms/search.php';
	}

}elseif($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['inside-add'])){

	/* Add New Mobilier Clients Form */
	include_once '../app/init.php';

	if($_POST['cate'] == 'mob'){

		$fath_cat =$_POST['father_cat'];
		$time = $_POST['client-number'];

		for ($i=1; $i <= $time; $i++) { 
			
			$full_name[] 	= $_POST['name'.$i];
			$action[] 		= $_POST['action'.$i];
			$number[] 		= $_POST['number'.$i];
			$adresse[] 		= $_POST['adrress'.$i];
			$category[] 	= $_POST['cat'.$i];
			$type[] 		= $_POST['type'.$i];
			$model[] 		= $_POST['model'.$i];
			$capacitie[] 	= $_POST['capacitie'.$i];
			$num_seats[] 	= $_POST['chesse'.$i];
			$year[] 		= $_POST['année'.$i];

		}

		$clients->setMobilInfo($full_name, $action, $fath_cat, $number, $adresse, $category, $type, $model, $capacitie, $num_seats, $year, $time, $poid = null);

		$step = $clients->VlidatClient();

		if($step == 0){

			header('location: ../index.php?action=client&section=new-add&reply=0');
			exit();

		}else{

			header('location: ../index.php?action=client&section=new-add&reply=1');
			exit();

		}

	/* Add New Imobilier Clients Form */	
	}elseif($_POST['cate'] == 'imo'){

		$fath_cat =$_POST['father_cat'];
		$time = $_POST['client-number'];

		for ($i=1; $i <= $time; $i++) { 
			
			$full_name[] 	= $_POST['name'.$i];
			$action[] 		= $_POST['action'.$i];
			$number[] 		= $_POST['number'.$i];
			$adresse[] 		= $_POST['adrress'.$i];
			$category[] 	= $_POST['cat'.$i];
			$surface[] 		= $_POST['surface'.$i];
			$chambr[] 		= $_POST['chambr'.$i];
			$dure[] 		= $_POST['dure'.$i];
		}

		$clients->setIMobilClientInfo($full_name, $action, $fath_cat, $number, $adresse, $category, $surface, $chambr, $dure, $time);

		$step = $clients->VlidatImoClient();

		if($step == 0){
			header('location: ../index.php?action=client&section=new-add&reply=0');
		}else{
			echo $step;
		}
	}

}else{
	header('locaton: ../index.php');
	exit();
}