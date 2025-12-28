<?php
$target = '2019-01-01';
$CountOrders = $orders->orderHistory($id, $target, '');
$limite = 10;
$pages = ceil(sizeof($CountOrders) / $limite);
$pager = 'profil';
$order = 'delivred_date';
$condition = " ORDER BY ".$order." LIMIT ".$limite;
$hOrders = $orders->orderHistory($id, $target, $condition);
?>
<div class="filter-panel br br-rd">
    <label>Voir Les Commande De : </label>
    <select name="sort" class="inpt-sort profil-sort" id="ord-srt" data-trg="orders">
        <option value="0">Tout Le Temps</option>
        <option value="1">Cette Mois</option>
        <option value="3">3 Mois</option>
        <option value="6">6 Mois</option>
        <option value="12">1 An</option>
    </select>
</div>
<div class="orders" id="all-orders">
  	<?php if($hOrders != 0){
  		  include_once $link.'inc/panels/fetch-orders.php';
  	}else{
  		  echo '<div>vous n\'avez pas d\'Command à montrer</div>';
  	} ?>
</div>
<?php if($pages > 1){
    include_once $link.'inc/panels/pagination.panel.php';
} ?>