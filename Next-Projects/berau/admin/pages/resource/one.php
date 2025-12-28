<?php
if(isset($_GET['id']) && is_numeric($_GET['id'])){

	/* Source Id */
	$id = $_GET['id'];

	/* Select Source Information With Id */
	$sourceinf = $resources->selectResource("WHERE resource_id = '{$id}'");

	/* Chek The Type Of Materiel */
	$table = $sourceinf['cat'] == 1 ? 'materiel' : 'imobilier'; 

	/* Select Materiel Of Source */
	$matinfo = $resources->selectResourcesMat($table, "WHERE res_id = '{$id}'");

	/* Set Type Of Action */
	$action = $sourceinf['action'] == 1 ? 'Avendr' : 'Location';

	/* Select Category Of Materiel */
    $category = $cate->getCategoryNameById($matinfo['cat_id']);
?>
	<div class="container-fluid">

		<!-- Client Information -->
		<div class="row">

			<div class="col-md-8 col-md-offset-2 show-clientinf">

				<!-- Client Info -->
				<div class="col-md-6 headerinf">
					<h3>Information De Resource</h3>
					<p><span>Nom Prenom  :</span> <?php echo $sourceinf['full_name']; ?></p>
					<p><span>Adresse  :</span> 	<?php echo $sourceinf['adresse']; ?></p>
					<p><span>Numero  :</span> 0 	<?php echo $sourceinf['number']; ?></p>
					<p><span>Action  :</span>  	<?php echo $action; ?></p>
					<p><span>Date  :</span>    	<?php echo $sourceinf['insc_date']; ?></p>
				</div>

				<div class="col-md-6 bodyinf" style="border-left: 1px solid #d8d8d8">
			<?php if($sourceinf['cat'] == 1){ ?>

					<!-- Mobilier Information -->
					<h3>Information D'offre</h3>
					<p id="cate" data-mass="<?php echo $category['cat_id']; ?>"><span>Mobilier :</span><?php echo $category['cat_name']; ?></p>
					<p id="type" data-mass="<?php echo $matinfo['type']; ?>"><span>Materiel :</span><?php echo $matinfo['type']; ?></p>
					<p id="model" data-mass="<?php echo $matinfo['model']; ?>"><span>Model :</span><?php echo $matinfo['model']; ?></p>
					<p id="capa" data-mass="<?php echo $matinfo['capacitie']; ?>"><span>Capacitie :</span><?php echo $matinfo['capacitie']; ?>kg</p>
					<p id="seat" data-mass="<?php echo $matinfo['num_seats']; ?>"><span>Chesse :</span><?php echo $matinfo['num_seats']; ?></p>
					<p id="year" data-mass="<?php echo $matinfo['year']; ?>"><span>Anèe :</span><?php echo $matinfo['year']; ?></p>
					<p id="price" data-mass="<?php echo $matinfo['price']; ?>"><span>Prix :</span><?php echo $matinfo['price']; ?>DA</p>

			<?php }elseif($sourceinf['cat'] == 2){ ?>

					<!-- imobilier Information -->
					<h3>Information D'offre</h3>
					<p id="cat" data-mass="<?php echo $category['cat_id']; ?>"><span>Imobilier :</span><?php echo $category['cat_name']; ?></p>
					<p id="surf" data-mass="<?php echo $matinfo['surface']; ?>"><span>surface :</span><?php echo $matinfo['surface']; ?>m²</p>
					<p id="chmb" data-mass="<?php echo $matinfo['chambr']; ?>"><span>chambr :</span><?php echo $matinfo['chambr']; ?></p>
					<p id="dure" data-mass="<?php echo $matinfo['dure']; ?>"><span>Dure :</span><?php echo $matinfo['dure']; ?>mois</p>
					<!--<p id="prix" data-mass="<?php echo $matinfo['price']; ?>"><span>Prix :</span><?php echo $matinfo['price']; ?>DA</p>-->

			<?php } ?>	
				</div>

			</div>

			<!-- Find Client For Rsources Button -->
			<div class="col-md-4 col-md-offset-4">
				<button class="btn-massi-p" id="searchclient" data-type="<?php echo $sourceinf['cat'] ?>">
				 Cherchie Des Client<i class="fa fa-search fa-lg" style="margin-left: 10px"></i>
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