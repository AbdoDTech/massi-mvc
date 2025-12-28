<div class="caption dark-shad">
	<span class="squar-img">
		<img src="uplaod/product/<?php echo $prod_info['prod_img'];?>" alt="<?php echo $prod_info['prod_name'].' '.$prod_info['prod_desc']; ?>">
	</span>
	<ul class="important-info">
		<li class="user user-name"><?php echo $prod_info['prod_name']; ?></li>
		<li class="user user-birth"><?php echo $prod_info['prod_desc']; ?></li>
	</ul>
</div>

<div class="all-user-info dark-shad">
	<ul>
		<li><span class="title">Quantitie Disponible:</span><?php echo $prod_info['prod_quanti']; ?> Piece</li>
		<li><span class="title">Prix De Vent : </span><?php echo $prod_info['prod_sell']; ?>.00 DA</li>
		<li><span class="title">Prix D'achat :</span><?php echo $prod_info['prod_buy']; ?>.00 DA</li>
		<li><span class="title">Categorie :</span><?php echo $cat_name['cat_name']; ?></li>
		<li>
			<span class="title">Dernièr Modification :</span>
			<?php echo $admin_name; ?>
		</li>
		<li>
			<span class="title">CodeBar :</span>
			<?php echo $prod_info['prod_cod']; ?>
		</li>
		<li>
			<span class="title">Total Command :</span>
			<?php echo $prod_info['prod_ord']; ?> Fois
		</li>
	</ul>
	<?php
	if($_SESSION['admin']['position'] == 'admin' || $_SESSION['admin']['position'] == 'boss'){
		if($prod_info['remise'] > 0){
			echo '<span class="btn--block discounter"> Ce produit a une remise de '.$prod_info['remise'].'%</span>';
			echo '<span class="btn btn--red btn--block" id="rem-discount" data-id="'.$prod_info['prod_id'].'"> Supprimer La Remise</span>';
		}
		echo '<span class="btn btn--blue btn--block" id="discount" data-id="'.$prod_info['prod_id'].'"> Réduction De Prix</span>';
	}
	?>
	<div id="disc-resault"></div>
</div>