<?php
$target = '2019-01-01';
$CountOrders = $orders->orderHistory($id, $target, '');
$limite = 10;
$pages = is_array($CountOrders) ? ceil(sizeof($CountOrders) / $limite) : 1;
$pager = 'profil';
$order = 'delivred_date';
$condition = " ORDER BY ".$order." LIMIT ".$limite;
$hOrders = $orders->orderHistory($id, $target, $condition);
?>

<div class="orders-section">
    <h2 class="row-title">Historic Des Commandes</h2>
    <div class="section-body br-3 br-rd" id="all-orders">
      	<?php 
        /* check if there is orders */
        if($hOrders != 0){ 
            /* fetch orders */
            foreach($hOrders as $order){ ?>
          		  <div class="order fx sb">
                    <div class="col type"><?=$order['order_type']; ?></div>
                    <div class="col price"><?=$order['total_price']; ?>.00 DZ</div>
                    <div class="col status"><span>Livré</span></div>
                    <div class="col status"><?=$order['delivred_date']; ?></div>
                    <div class="col action">
                      <i class="fa fa-refresh order-it" data-id="<?=$order['order_id']; ?>"></i>
                      <i class="fa fa-edit edit-it" data-id="<?=$order['order_id']; ?>"></i>
                      <i class="fa fa-eye see-it" data-id="<?=$order['order_id']; ?>"></i>
                    </div>
                </div>
      	<?php 
            }
        }else{
            /* show err msg */
      		  echo '<div>vous n\'avez pas d\'Command à montrer</div>';
      	} ?>
    </div>
</div>
<?php if($pages > 1){
    include_once $link.'inc/panels/pagination.panel.php';
} ?>