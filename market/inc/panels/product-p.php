<?php 
$disc = $product['remise'] > 0 ? 'discounted' : '';
$discount = $product['remise'] > 0 ? '<span class="discount br-rd">-'.$product['remise'].'%</span>' : '';
$text = '<strong>'.$product['prod_name'].'</strong> '.$product['prod_desc'];
$desc = strlen($text) > 50 ? substr($text, 0, 47).'...' : $text;
?>
<div class="product br-3 br-rd">
    <div class="product-img">
        <img 
            class="res-img" 
            src="Admin/uplaod/product/<?php echo $product['prod_img'];?>" alt="<?php echo $product['prod_name'] .' '. $product['prod_desc'];?>">
    </div>
    <div class="product-info text-left">
        <p class="info-head"><?php echo $desc;?></p>
        <div class="price-area">
            <span class="product-price <?php echo $disc;?>"><?php echo $product['old_price'];?>DA</span>
            <span class="new-price <?php echo $disc;?>"><?php echo $product['prod_sell'];?>DA</span>
            <?php echo $discount; ?>
        </div>
        <div class="actions fx sb">
            <input type="hidden" name="id" class="his-id" data-id="<?php echo $product['prod_id'];?>">
            <i class="fa fa-eye fa-lg see-product"></i>
            <i class="fa fa-heart fa-lg love-product"></i>
            <i class="fa fa-cart-plus fa-lg buy-product"></i>
        </div>
    </div>
</div> 