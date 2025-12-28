<?php 
$basicPrice = $product['remise'] > 0 ? $product['old_price'] : $product['prod_sell'];
$newPrice = $product['remise'] > 0 ? '<span class="product--new br-rd">'.$product['prod_sell'].'DA</span>' : '';
$discStatus = $product['remise'] > 0 ? 'discounted' : '';
$text = '<strong>'.$product['prod_name'].'</strong> '.$product['prod_desc'];
$desc = strlen($text) > 53 ? substr($text, 0, 49).'...' : $text;
?>
<div class="product br br-rd">
    <div class="product--caption">
        <img src="Admin/uplaod/product/<?php echo $product['prod_img'];?>" alt="<?php echo $product['prod_name'] .' '. $product['prod_desc'];?>">
    </div>
    <div class="product--info">
        <p class="prod-info-head"><?php echo $desc;?></p>
        <div class="price--area <?php echo $discStatus; ?>">
            <span class="product--price"><?php echo $basicPrice;?>DA</span>
            <?php echo $newPrice;?>
        </div>
        <div class="actions">
            <input type="hidden" name="id" class="his-id" data-id="<?php echo $product['prod_id'];?>">
            <i class="fa fa-eye fa-2x see-product"></i>
            <i class="fa fa-heart fa-2x love-product"></i>
            <i class="fa fa-cart-plus fa-2x buy-product"></i>
        </div>
    </div>
</div>