<?php 
$condition = "WHERE prod_quanti != 0  ORDER BY remise DESC LIMIT 4";
$best_offre = $product->selectProducts($condition);

$condition = "WHERE prod_quanti != 0  ORDER BY prod_ord DESC LIMIT 4";
$best_sell = $product->selectProducts($condition);

$wish_list = $myList->selectWishList($id);
?>
<div class="wishlist">

    <div class="best-offer wish-section">
        <div class="section-head br br-rd"> Votr Wish List</div>
        <div class="section-body wish-body">
            <?php
            if($wish_list['status'] > 0){
                $volume = sizeof($wish_list['content']);
                $size = $volume > 4 ? 4 : $volume;
                for($i = 0; $i < $size; $i++){
                    $product = $wish_list['content'][$i];
                    require $link.'inc/panels/product-p.php';
                }
                if($volume > 4){
                    include_once $link.'inc/panels/wishlist.table.php';
                }
            }else{
                echo $wish_list['content'];
            }
            ?>
        </div>
    </div>

    <div class="best-offer wish-section">
        <div class="section-head br br-rd">Millieur Vent</div>
        <div class="section-body">
            <?php
            foreach($best_offre as $product):
                require $link.'inc/panels/product-p.php';
            endforeach;
            ?>
        </div>
    </div>

    <div class="best-sell wish-section">
        <div class="section-head br br-rd"> Les Plus Vendus</div>
        <div class="section-body">
            <?php
            foreach($best_sell as $product):
                require $link.'inc/panels/product-p.php';
            endforeach;
            ?>
        </div>
    </div>
</div>