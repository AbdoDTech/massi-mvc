<?php
/* Ajax Return Spicific Form */
if(isset($_POST['type'])){ 

	/* the name of the form needed */
	$type = $_POST['type'];

	/* include the form needed Depand On The variabl */
	include_once '../inc/forms/'.$type.'.php';

}elseif($_SERVER['REQUEST_METHOD'] == 'POST'){

	/* Include The Initialize File */
	include_once '../app/init.php';

	if(isset($_POST['offre_mobil'])){

		$register->setMobilOffreInfo($_POST['name'], $_POST['action'], $_POST['categ'], $_POST['number'], $_POST['adrress'], $_POST['cat'], $_POST['typee'], $_POST['model'], $_POST['capacitie'], $_POST['chesse'], $_POST['année'], $_POST['poid']);

		$result = $register->VlidatMobilOffer();
		
		if($result == 0){
			header('location: ../index.php?action=result&status=0');
			exit();
		}else{
			header('location: ../index.php?action=result&status=1');
			exit();
		}

	}elseif(isset($_POST['offre_imobil'])){

		$register->setIMobilOffreInfo($_POST['name'], $_POST['action'], $_POST['categ'], $_POST['number'], $_POST['adress'], $_POST['cat'], $_POST['surface'], $_POST['chambr'], $_POST['dure'], $_POST['contrat']);

		$result = $register->VlidatImobilOffer();

		if($result == 0){
			header('location: ../index.php?action=result&status=0');
			exit();
		}else{
			header('location: ../index.php?action=result&status=1');
			exit();
		}

	}elseif(isset($_POST['cherche_mobil'])){
		
		$register->setMobilOffreInfo($_POST['name'], $_POST['action'], $_POST['categ'], $_POST['number'], $_POST['adrress'], $_POST['cat'], $_POST['typee'], $_POST['model'], $_POST['capacitie'], $_POST['chesse'], $_POST['année']);

		$result = $register->VlidatComand();

		if($result == 0){
			header('location: ../index.php?action=result&status=0');
			exit();
		}else{
			header('location: ../index.php?action=result&status=1');
			exit();
		}
			
	}elseif(isset($_POST['cherche_imobil'])){
		
		$register->setIMobilOffreInfo($_POST['name'], $_POST['action'], $_POST['categ'], $_POST['number'], $_POST['adrress'], $_POST['cat'], $_POST['surface'], $_POST['chambr'], $_POST['dure']);

		$result = $register->VlidatImoCom();

		if($result == 0){
			header('location: ../index.php?action=result&status=0');
			exit();
		}else{
			header('location: ../index.php?action=result&status=1');
			exit();
		}		
	
	}else{
		header('location: index.php');
		exit();
	}
}else{
	header('location: index.php');
	exit();
}