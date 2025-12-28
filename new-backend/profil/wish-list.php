<?php 
$condition = "WHERE prod_quanti != 0  ORDER BY remise DESC LIMIT 4";
$best_offre = $product->selectProducts($condition);

$condition = "WHERE prod_quanti != 0  ORDER BY prod_ord DESC LIMIT 4";
$best_sell = $product->selectProducts($condition);

$wish_list = $myList->selectWishList($id);
?>
<div class="wishlist">

    <div class="wish-section">
        <h2 class="row-title">Produit Aime Par Vous</h2>
        <div class="wish-body fx">
            <?php
            if($wish_list['status'] > 0){
                foreach ($wish_list['content'] as $product) {
                    require $link.'inc/panels/product-p.php';
                }
            }else{
                echo $wish_list['content'];
            }
            ?>
        </div>
    </div>
</div>