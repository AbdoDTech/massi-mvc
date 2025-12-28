<div class="content--info">
	<div class="prs-info br br-rd">
		<div class="info--caption">
			<span class="caption--img squar-img br br-rd">
				<img src="upload/user.png" alt="">
			</span>
		</div>
		<?php $dress = strlen($user['adress']) > 20 ? substr($user['adress'],0,18).'...' : $user['adress']; ?>
		<ul class="info--allinfo info-list">
			<li>Nom : <span><?php echo $user['fname'].' '.$user['lname']; ?></span></li>
			<li>Email : <span><?php echo $user['email']; ?></span></li>
			<li>Adress : <span><?php echo $dress; ?></span></li>
			<li>Telephon : <span>0<?php echo $user['phone_num']; ?></span></li>
			<li>Date De Naissance : <span><?php echo $user['date_birth']; ?></span></li>
			<li>Date De Rejoindr : <span><?php echo $user['date_of_join']; ?></span></li>
		</ul>
	</div>
	<div class="curent-order br br-rd">
		<ul class="info-list">
			<?php if($current['status'] == 1){
			$cmnd = date("h:i:sa", strtotime($current['order']['order_date'])); ?>
			<h4>Command Actuel </h4>
			<li>Commandé a : <span> <?php echo $cmnd;?></span></li>
			<li>Etat D'command : <span> <?php echo $current['order']['status']; ?></span></li>
			<li>Code De Livraison : <span> <?php echo $current['order']['order_code']; ?></span></li>
			<li>Type De livraison : <span> <?php echo $current['order']['order_type']; ?></span></li>
			<li>Total Produits : <span> <?php echo $current['prods']; ?> Produits</span></li>
			<li>Prix Total : <span> <?php echo $current['order']['total_price']; ?> DA</span></li>
			<?php }else{
				echo $current['order'];
			} ?>

		</ul>
	</div>
</div>
<div class="content--stq">
	<div class="stq--filter br br-rd">
        <label>Voir Les Statistique De : </label>
        <select name="sort" class="inpt-sort profil-sort" id="prf-srt">
              <option value="0">Tout Le Temps</option>
              <option value="1">Cette Mois</option>
              <option value="3">3 Mois</option>
              <option value="6">6 Mois</option>
              <option value="12">1 An</option>
        </select>
	</div>
	<div class="stq--block">
		<div class="stq br br-rd">Le Nombre D'command
			<span id="stq-ord"><?php echo $sttstq['order']; ?> Command</span>
		</div>
		<div class="stq br br-rd">Produits Achetés<span id="stq-prod"><?php echo $sttstq['prods']; ?> Produit</span></div>
		<div class="stq br br-rd">Total Dépensé<span id="stq-prc"><?php echo $sttstq['price']; ?> DA</span></div>
		<div class="stq br br-rd">Produit Aimé<span id="stq-lke"><?php echo $sttstq['likes']; ?> Produit</span></div>
	</div>
</div>
<div class="content--orders">
	<div class="orders--head br br-rd"><h3> Vos Trois Dernières Commandes </h3></div>
	<div class="orders--body br br-rd">
		<?php $lng = sizeof($order) > 3 ? 3 : sizeof($order);
		for($i = 0; $i < $lng; $i++){ ?>
		<div class="order">
			<span class="order-cap">
				<img class="squar-img" src="Admin/uplaod/product/<?php echo $order[$i]['images'][0]; ?>">
				<img class="squar-img" src="Admin/uplaod/product/<?php echo $order[$i]['images'][1]; ?>">
			</span>
			<ul class="order-inf">
				<li>Type : <?php echo $order[$i]['order_type']; ?></li>
				<li>Commandé : <?php echo $order[$i]['order_date']; ?></li>
				<li>Livré : <?php echo $order[$i]['delivred_date']; ?></li>
				<li>Livré Par : <?php echo $order[$i]['admin_name']; ?></li>
				<li>Prix Total : <?php echo $order[$i]['total_price']; ?> DA</li>
			</ul>
		</div>
		<?php } ?>
	</div>
</div>