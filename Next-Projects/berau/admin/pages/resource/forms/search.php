<?php
$idr = $result['client_id'];
$clientinf = $clients->selectclient("WHERE client_id = '{$idr}'");
$categorys = $cate->getCategoryNameById($result['cat_id']);
$action = $clientinf['action'] == 1 ? 'Avendre' : 'Location'; 
?>

<div class="row">		

	<div class="col-md-8 col-md-offset-2 show-clientinf">

		<div class="col-md-6 headerinf">
			<h3>Information De Client</h3>
			<p><span>Nom Prenom  </span><?php echo $clientinf['full_name']; ?></p>
			<p><span>Adresse  :</span><?php echo $clientinf['adresse']; ?></p>
			<p><span>Numero  :</span>0 <?php echo $clientinf['number']; ?></p>
			<p><span>Action  :</span><?php echo $action; ?></p>
			<p><span>Date  :</span><?php echo $clientinf['insc_date']; ?></p>
		</div>

		<div class="col-md-6 bodyinf" style="border-left: 1px solid #d8d8d8">

	<?php if($clientinf['cat'] == 1){ ?>

			<h3>Information De Command</h3>
			<p><span>Mobilier :</span><?php echo $categorys['cat_name']; ?></p>
			<p><span>Materiel :</span><?php echo $result['type']; ?></p>
			<p><span>Model :</span><?php echo $result['model']; ?></p>
			<p><span>Capacitie :</span><?php echo $result['capacitie']; ?>kg</p>
			<p><span>Chesse :</span><?php echo $result['num_seats']; ?></p>
			<p><span>Anèe :</span><?php echo $result['year']; ?></p>
			<p><span>Prix :</span><?php echo $result['price']; ?>DA</p>

	<?php }elseif($clientinf['cat'] == 2){ ?>

			<h3>Information De Command</h3>
			<p><span>Imobilier :</span><?php echo $categorys['cat_name']; ?></p>
			<p><span>surface :</span><?php echo $result['surface']; ?>m</p>
			<p><span>chambr :</span><?php echo $result['chambr']; ?></p>
			<p><span>Dure :</span><?php echo $result['dure']; ?>mois</p>
			<!--<p><span>Prix :</span><?php echo $result['price']; ?>DA</p>-->

	<?php } ?>
		</div>

	</div>

</div>	