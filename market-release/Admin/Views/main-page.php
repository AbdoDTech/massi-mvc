<?php
/* get all statistique */
/* statique panel info */
$date = '01-01-2020';
$clientStq = $client->getStatistique($date);
$orderStq = $orders->getStatistique($date);
$productStq = $product->getStatistique($date);
$messageStq = $messages->getStatistique($date);
/* get online new orders express */
$condition = " WHERE order_type = 'Express' AND status = 'Nouveau' ORDER BY order_date ASC LIMIT 10";
$exorders = $orders->selectOrdersCostum($condition);
/* get online new orders standard */
$condition = " WHERE order_type = 'Standard' AND status = 'Nouveau' ORDER BY order_date ASC LIMIT 10";
$storders = $orders->selectOrdersCostum($condition);
/* get sent and waiting orders */
$condition = " WHERE status = 'En Attente' OR status = 'Envoyé' ORDER BY order_date ASC LIMIT 10";
$wtorders = $orders->selectOrdersCostum($condition);
/* get delivred orders */
$condition = " WHERE status = 'livré' ORDER BY order_date DESC LIMIT 10";
$dlorders = $orders->selectOrdersCostum($condition);
?>

<section class="statique-section">
	<div class="filter-panel dark-shad">
        <div class="sorting">
            <label>Afficher Les Statistiques De : </label>
            <select name="sort" class="inpt-sort ord-sort" id="sort">
                  <option value="0">Tout le temp</option>
                  <option value="1">Aujourd'hui</option>
                  <option value="7">Cette semaine</option>
                  <option value="30">Ce mois-ci</option>
                  <option value="90">Les 3 derniers mois</option>
                  <option value="180">Les 6 derniers mois</option>
                  <option value="365">La dernier anné</option>
            </select>
        </div>
    </div>
    <div class="stq-panels"> 
        <div class="stq-panel first-stq dark-shad">
            <p>Visiteur<i class="fa fa-users fa-2x"></i></p>
            <span><?php echo $clientStq['visiturs'];?> Visiteur</span>
            <span><?php echo $clientStq['all'];?> Inscrit</span>
            <span><?php echo $clientStq['active'];?> Actif</span>
        </div>
        <div class="stq-panel second-stq dark-shad">
            <p>Commande<i class="fa fa-shopping-cart fa-2x"></i></p>
            <span><?php echo $orderStq['all'];?> Commande</span>
            <span><?php echo $orderStq['delivred'];?> livré</span>
            <span><?php echo $orderStq['waiting'];?> En attente</span>
        </div>
        <div class="stq-panel therd-stq dark-shad">
            <p>Produit<i class="fa fa-tags fa-2x"></i></p>
            <span><?php echo $productStq['all'];?> Produit</span>
            <span><?php echo $productStq['fully'];?> Disponible</span>
            <span><?php echo $productStq['empty'];?> Indisponible</span>
        </div>
        <div class="stq-panel forth-stq dark-shad">
            <p>Message<i class="fa fa-envelope fa-2x"></i></p>
            <span><?php echo $messageStq['all'];?> Message</span>
            <span><?php echo $messageStq['new'];?> Nouveau</span>
            <span><?php echo $messageStq['review'];?> Commantaire</span>
        </div>
    </div>
</section>

<section class="work-section">
	<div class="new-orders dark-shad">
		<h3>commandes à confirme et livrer:</h3>
		<ul class="new-orders-ex new-ords">
		<?php foreach($exorders as $exorder){ 
			echo '<li class="new-order order-ex see-info" data-id="'.$exorder['id'].'" data-name="orders">
					<span><i class="fa fa-'.$exorder['status'].' fa-md"></i>'.$exorder['email'].'</span>
					<span class="rgt">il\'y a '.$exorder['time'].'</span>
					<span>'.$exorder['type'].'</span>
					<span class="rgt">'.$exorder['price'].'</span>
				</li>';
		} ?>
		</ul>
		<ul class="new-orders-st new-ords">
			<?php foreach($storders as $storder){ 
			echo '<li class="new-order order-st see-info" data-id="'.$storder['id'].'" data-name="orders">
					<span><i class="fa fa-'.$storder['status'].' fa-md"></i>'.$storder['email'].'</span>
					<span class="rgt">il\'y a '.$storder['time'].'</span>
					<span>'.$storder['type'].'</span>
					<span class="rgt">'.$storder['price'].'</span>
				</li>';
		} ?>
		</ul>
	</div>
	<div class="work-links dark-shad">
		<h3>liens courts:</h3>
		<ul>
			<li class="new-link" data-panel="live"><i class="fa fa-plus fa-lg"></i> Nouvelle Commande</li>
			<li class="new-link" data-panel="purchase"><i class="fa fa-plus fa-lg"></i> Nouvelle Achat</li>
			<li class="new-link" data-panel="client"><i class="fa fa-plus fa-lg"></i> Nouveau Client</li>
			<li class="new-link" data-panel="product"><i class="fa fa-plus fa-lg"></i> Nouveau Produit</li>
			<li class="new-link" data-panel="message"><i class="fa fa-plus fa-lg"></i> Nouveau Message</li>
			<li class="new-link" data-panel="partner"><i class="fa fa-plus fa-lg"></i> Nouveau partenair</li>
		</ul>
	</div>
</section>
<section class="info-section">    
    <div class="sent-orders dark-shad">
        <h3>commandes confirmer:</h3>
        <ul class="sent-orders-ex new-ords">
        <?php foreach($wtorders as $wtorder){ 
            echo '<li class="new-order see-info" data-id="'.$wtorder['id'].'" data-name="orders">
                    <span><i class="fa fa-'.$wtorder['status'].' fa-md"></i>'.$wtorder['email'].'</span>
                    <span class="rgt">il\'y a '.$wtorder['time'].'</span>
                    <span>'.$wtorder['type'].'</span>
                    <span class="rgt">'.$wtorder['price'].'</span>
                </li>';
        } ?>
        </ul>
    </div>
    <div class="delivres-orders dark-shad">
        <h3>Commandes livré:</h3>
        <ul class="delivres-orders-ex new-ords">
        <?php foreach($dlorders as $dlorder){ 
            echo '<li class="new-order see-info" data-id="'.$dlorder['id'].'" data-name="orders">
                    <span><i class="fa fa-'.$dlorder['status'].' fa-md"></i>'.$dlorder['email'].'</span>
                    <span class="rgt">il\'y a '.$dlorder['time'].'</span>
                    <span>'.$dlorder['type'].'</span>
                    <span class="rgt">'.$dlorder['price'].'</span>
                </li>';
        } ?>
        </ul>
    </div>
</section>
<!-- Interactive POP-UP show user info -->
<div class="pop-up">
    <div class="in-pop">
        <span class="close"> <i class="fa fa-close fa-lg colored"></i></span>
        <div id="resault"></div>
    </div>
</div>