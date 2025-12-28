<?php
if(isset($_POST['client']) && isset($_POST['diagnostique-1'])){
	include '../App/init.php';
	include '../Include/functions.php';

	// check client info
	$result = checkClientInfo($_POST['client'], $_POST['telephone'], $_POST['voiture'], $_POST['imatriculation'], $_POST['kilometrage']);
	if($result['status'] == 0){

		// check if user exist
		$condition = " WHERE name = '".$_POST['client']."'";
		$user = $client->selectClient($condition);
		if(is_array($user)){
			$user = $user['id'];

			// check if car exist
			$condition = " WHERE regestration = '".$_POST['imatriculation']."'";
			$hiscar = $car->selectCar($condition);
			if($hiscar == 0){

				//insert new car and get the id
				$car->addNewCar($_POST['voiture'], $_POST['imatriculation'], $_POST['kilometrage'], $user);
				$carid = $car->carId();
			}else {
				$carid = $hiscar['id'];
			}
		}elseif($user == 0){

			// create new client and get his id
			$client->addNewClient($_POST['client'], $_POST['telephone'], $_POST['adress']);
			$user = $client->clientId();

			//insert new car
			$car->addNewCar($_POST['voiture'], $_POST['imatriculation'], $_POST['kilometrage'], $user);
			$carid = $car->carId();
		}

		//insert new bill and get id 
		$bill->addNewBill($user, $carid, $_POST['prix-total']);
		$billid = $bill->billId();

		for ($i=1; $i <= $_POST['rows-counter']; $i++) { 
			$total = $_POST['prix-'.$i] * $_POST['unite-'.$i];
			$diagnostic->addNewDiagnostic($_POST['diagnostique-'.$i], $_POST['prix-'.$i], $_POST['unite-'.$i], $total, $carid, $billid);
		}
		$result['billid'] = $billid;
	}

	echo json_encode($result);
	die();

}else {
	echo 'wrong adress';
}