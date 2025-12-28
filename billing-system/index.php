<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Generation Electric</title>
	<link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@200;300;400;600&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="Libs/css/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="Libs/css/normalize.css">
	<link rel="stylesheet" type="text/css" href="Libs/css/style.css">
</head>
<body>
	<form class="form billing-form container">
		<h2 class="form-header text-center">Ajouter Client</h2>
		<div class="client-section">
			<div class="input-area">
				<i class="fa fa-user input-i"></i>
				<input type="text" name="client" class="input" placeholder="Nom de client">
			</div>
			<div class="input-area">
				<i class="fa fa-phone input-i"></i>
				<input type="text" name="telephone" class="input" placeholder="Numero telephone">
			</div>
			<div class="input-area">
				<i class="fa fa-map-marker input-i"></i>
				<input type="text" name="adress" class="input" placeholder="Adresse">
			</div>
			<div class="input-area">
				<i class="fa fa-car input-i"></i>
				<input type="text" name="voiture" class="input" placeholder="Nom de voiture">
			</div>
			<div class="input-area">
				<i class="fa fa-hashtag input-i"></i>
				<input type="text" name="imatriculation" class="input" placeholder="Imatriculation">
			</div>
			<div class="input-area">
				<i class="fa fa-dashboard input-i"></i>
				<input type="text" name="kilometrage" class="input" placeholder="Kilometrage véhicule">
			</div>
		</div>

		<div class="billing-section">
			
			<div class="billing-rows">
				<div class="input-groupe diag-row">
					<div class="input-area diag">
						<i class="fa fa-gear input-i"></i>
						<input type="text" name="diagnostique-1" class="input" placeholder="diagnostique">
					</div>
					<div class="input-area quant">
						<i class="fa fa-asterisk input-i"></i>
						<input type="text" name="unite-1" class="input" placeholder="Unite" value="1">
					</div>
					<div class="input-area price">
						<i class="fa fa-money input-i"></i>
						<input type="text" name="prix-1" class="input trigger" placeholder="Prix Unitaire" value="0">
					</div>
					<div class="remove-area remove-row"><i class="fa fa-trash fa-lg"></i></div>
				</div>
			</div>

			<div class="action-groupe">
				<div class="input-area">
					<i class="fa fa-money input-i"></i>
					<input type="text" name="prix-total" class="input" id="prix-total" value="0">
				</div>
				<span class="btn-orange btn" id="new-row">Ajouter row</span>
			</div>

			<input type="hidden" name="rows-counter" id="rows-counter" value="1">

		</div>
		<div class="btn-groupe">
			<input type="submit" name="submit" value="Imprimier" class="btn btn-main print">
		</div>
		<div class="result"></div>
	</form>

	<script src="Libs/js/jquery-2.2.45.min.js"></script>
	<script src="Libs/js/plugins.js"></script>
	<script src="Libs/js/ajax.js"></script>
</body>
</html>