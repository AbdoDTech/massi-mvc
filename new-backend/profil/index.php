<?php
if(is_array($current['order'])) {
    $cmd = date("h:i:sa", strtotime($current['order']['order_date']));

?>
<div class="current-info fx sb">
	<h2 class="row-title">Vos Dernières Actualitie</h2>
	<ul class="current-order br-3 br-rd">
		<h3 class="">Command Actual</h3>
		<li><span class="title">Etat: </span><span class="desc"><?=$current['order']['status'];?></span></li>
		<li><span class="title">Commandé: </span><span class="desc"><?=$cmd;?></span></li>
		<li><span class="title">Serial: </span><span class="desc"><?=$current['order']['order_code'];?></span></li>
		<li><span class="title">Type: </span><span class="desc"><?=$current['order']['order_type'];?></span></li>
		<li><span class="title">Prix: </span><span class="desc"><?=$current['order']['total_price'];?>.00DZ</span></li>
	</ul>
	<div class="current-cart br-3 br-rd">
		<h4 class="">votre panie ets vierge</h4>
	</div>
</div>
<?php }else{ ?>
	<div class="current-info fx sb">
	<h2 class="row-title">Vos Dernières Actualitie</h2>
	<ul class="current-order br-3 br-rd">
		<h4 class="">ya acune Command Actual</h4>
	</ul>
	<div class="current-cart br-3 br-rd">
		<h4 class="">votre panie ets vierge</h4>
	</div>
</div>
<?php } ?>

<div class="user-statistc">
	<div class="statistc-head fx sb">
        <h2>Voir Les Statistique De : </h2>
        <select name="sort" class="inpt-sort profil-sort inpt inpt-select" id="prf-srt">
              <option value="0">Tout Le Temps</option>
              <option value="1">Cette Mois</option>
              <option value="3">3 Mois</option>
              <option value="6">6 Mois</option>
              <option value="12">1 An</option>
        </select>
	</div>
	<div class="statistics-row fx sb">
		<div class="statistic-panel br-3 br-rd">
			<h3 class="statistic-title" id="stq-ord"><?php echo $sttstq['order']; ?></h3>
			<p class="statistic-desc">Command</p>
		</div>
		<div class="statistic-panel br-3 br-rd">
			<h3 class="statistic-title" id="stq-prc"><?php echo $sttstq['price']; ?> DZ</h3>
			<p class="statistic-desc">Dépensé</p>
		</div>
		<div class="statistic-panel br-3 br-rd">
			<h3 class="statistic-title" id="stq-lke"><?php echo $sttstq['likes']; ?></h3>
			<p class="statistic-desc">Produit Aimé</p>
		</div>
	</div>
</div>

<div class="orders-section">
	<h2 class="row-title">Vos Dernières Commandes</h2>
	<div class="section-body br-rd br-3">
		<?php
		if(is_array($order)){
			$lng = sizeof($order);
			for($i = 0; $i < $lng; $i++){ ?>
				<div class="order fx sb">
					<div class="col type"><?=$order[$i]['order_type']; ?></div>
					<div class="col price"><?=$order[$i]['total_price']; ?>.00 DZ</div>
					<div class="col status"><span>Livré</span></div>
					<div class="col status"><?=$order[$i]['delivred_date']; ?></div>
					<div class="col action">
						<i class="fa fa-refresh order-it" data-id="<?=$order[$i]['order_id']; ?>"></i>
						<i class="fa fa-edit edit-it" data-id="<?=$order[$i]['order_id']; ?>"></i>
						<i class="fa fa-eye see-it" data-id="<?=$order[$i]['order_id']; ?>"></i>
					</div>
				</div><?php 
			}
		}else { ?>
			<div class="order">
				<h4>Vous navez aucune command pour s'affichie</h4>
			</div>
		<?php } ?>
	</div>
</div>
