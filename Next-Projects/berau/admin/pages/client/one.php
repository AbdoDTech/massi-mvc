<?php
if(isset($_GET['id']) && is_numeric($_GET['id'])){
	$id = $_GET['id'];
	$clientinfo = $clients->selectclient("WHERE client_id = '{$id}'");
	$table = $clientinfo['cat'] == 1 ? 'command' : 'imo_command';
	$matinfo = $clients->selectClientNeeds($id, $table);
	$action = $clientinfo['action'] == 1 ? 'Achat' : 'Location';
    $category = $cate->getCategoryNameById($matinfo['cat_id']);
?>
	<div class="container-fluid">

		<!-- Client Information -->
		<div class="row">

			<div class="col-md-8 col-md-offset-2 show-clientinf">

				<div class="col-md-6 headerinf">
					<h3>Information De Source</h3>
					<p><span>Nom Prenom  :</span> <?php echo $clientinfo['full_name']; ?></p>
					<p><span>Adresse  :</span> 	<?php echo $clientinfo['adresse']; ?></p>
					<p><span>Numero  :</span> 0 	<?php echo $clientinfo['number']; ?></p>
					<p><span>Action  :</span>  	<?php echo $action; ?></p>
					<p><span>Date  :</span>    	<?php echo $clientinfo['insc_date']; ?></p>
				</div>

				<div class="col-md-6 bodyinf" style="border-left: 1px solid #d8d8d8">
			<?php if($clientinfo['cat'] == 1){ ?>

					<h3>Information D'offre</h3>
					<p id="cate" data-mass="<?php echo $category['cat_id']; ?>"><span>Mobilier :</span><?php echo $category['cat_name']; ?></p>
					<p id="type" data-mass="<?php echo $matinfo['type']; ?>"><span>Materiel :</span><?php echo $matinfo['type']; ?></p>
					<p id="model" data-mass="<?php echo $matinfo['model']; ?>"><span>Model :</span><?php echo $matinfo['model']; ?></p>
					<p id="capa" data-mass="<?php echo $matinfo['capacitie']; ?>"><span>Capacitie :</span><?php echo $matinfo['capacitie']; ?>kg</p>
					<p id="seat" data-mass="<?php echo $matinfo['num_seats']; ?>"><span>Chesse :</span><?php echo $matinfo['num_seats']; ?></p>
					<p id="year" data-mass="<?php echo $matinfo['year']; ?>"><span>Anèe :</span><?php echo $matinfo['year']; ?></p>
					<p id="price" data-mass="<?php echo $matinfo['price']; ?>"><span>Prix :</span><?php echo $matinfo['price']; ?>DA</p>

			<?php }elseif($clientinfo['cat'] == 2){ ?>

					<h3>Information D'offre</h3>
					<p id="cat" data-mass="<?php echo $category['cat_id']; ?>"><span>Imobilier :</span><?php echo $category['cat_name']; ?></p>
					<p id="surf" data-mass="<?php echo $matinfo['surface']; ?>"><span>surface :</span><?php echo $matinfo['surface']; ?>m²</p>
					<p id="chmb" data-mass="<?php echo $matinfo['chambr']; ?>"><span>chambr :</span><?php echo $matinfo['chambr']; ?></p>
					<p id="dure" data-mass="<?php echo $matinfo['dure']; ?>"><span>Dure :</span><?php echo $matinfo['dure']; ?>mois</p>
					<!--<p id="prix" data-mass="<?php echo $matinfo['price']; ?>"><span>Prix :</span><?php echo $matinfo['price']; ?>DA</p>-->

			<?php } ?>	
				</div>

			</div>
			<div class="col-md-4 col-md-offset-4">
				<button class="btn-massi-p" id="searchsource" data-type="<?php echo $clientinfo['cat'] ?>">
				 Cherchie Des Source<i class="fa fa-search fa-lg" style="margin-left: 10px"></i>
				</button>
			</div>

		</div>

		<!-- Resource Matches -->
		<div id="show-resources" style="margin-bottom: 50px">
			
		</div>

	</div>

<?php 
}else{
	header('location: index.php');
	exit();
}