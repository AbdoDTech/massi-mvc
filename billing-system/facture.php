 <?php
if(isset($_GET['slag'])){
	include 'App/init.php';
	$condition = " WHERE id = '".$_GET['slag']."'";
	$mybill = $bill->selectBill($condition);
	if($mybill != 0){
		//select client info
		$condition = " WHERE id = '".$mybill['client_id']."'";
		$info = $client->selectClient($condition);
		//select car info
		$condition = " WHERE id = '".$mybill['car_id']."'";
		$mycar = $car->selectCar($condition);
		//select diagnostics
		$condition = " WHERE bill_id = '".$mybill['id']."'";
		$diagnostics = $diagnostic->selectdiagnostics($condition);

?>
		<!DOCTYPE html>
		<html lang="en">
		<head>
			<meta charset="UTF-8">
			<meta name="viewport" content="width=device-width, initial-scale=1.0">
			<title>Facture</title>
			<link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@200;300;400;600&display=swap" rel="stylesheet">
			<link rel="stylesheet" type="text/css" href="Libs/css/font-awesome.min.css">
			<link rel="stylesheet" type="text/css" href="Libs/css/normalize.css">
			<link rel="stylesheet" type="text/css" href="Libs/css/style.css">
		</head>
		<body>
			<div class="facture">

				<div class="fac-head">
					<h2 class="header-title text-center">BON NUM: <?=$mybill['id']; ?></h2>
					<ul class="info-section">
						<li>Client: <?=$info['name']; ?></li>
						<li>Véhicule: <?=$mycar['name']; ?></li>
						<li>Vin: <?=$mycar['regestration']; ?></li>
						<li>Kilométrage: <?=$mycar['distance']; ?>KM</li>
						<li>Date d'impression: <?=$mybill['date']; ?></li>
					</ul>
					<div class="logo-section">
						<img src="Libs/images/logo.png">
					</div>
				</div>

				<div class="fac-body">
					<div class="bill-row bill-head">
						<div class="col col-num">#</div>
						<div class="col col-diag">Diagnostic</div>
						<div class="col col-quant">Quantitie</div>
						<div class="col col-price">Prix Unitaire</div>
						<div class="col col-total">Total</div>
					</div>
					<?php
					$i = 1;
					foreach($diagnostics as $item){ ?>
						<div class="bill-row bill-head">
							<div class="col col-num"><?=$i;?></div>
							<div class="col col-diag"><?=$item['title'] ;?></div>
							<div class="col col-quant"><?=$item['unites'] ;?></div>
							<div class="col col-price"><?=$item['price'] ;?>.00DA</div>
							<div class="col col-total"><?=$item['total_price'] ;?>.00DA</div>
						</div>
					<?php $i++;
				    } ?>
				    <div class="bill-row bill-last">
						<div class="col col-num"></div>
						<div class="col col-diag"></div>
						<div class="col col-quant"></div>
						<div class="col col-price"></div>
						<div class="col col-total"></div>
					</div>

					<div class="total-price"><span>Prix Total: <?=$mybill['price'] ;?>.00DA</span></div>
				</div>
				<ul class="fac-footer">
					<li><i class="fa fa-at"></i>Email: boss@gmail.com</li>
					<li><i class="fa fa-phone"></i>Telephone: 0770121258</li>
					<li><i class="fa fa-map-marker"></i>Adress: City kabob setif</li>
				</ul>
			</div>
			<script type="text/javascript">
				window.print();
			</script>
		</body>
		</html>

<?php
	}else{
		header('location: index.php');
	}
}else {
	header('location: index.php');
}
?>