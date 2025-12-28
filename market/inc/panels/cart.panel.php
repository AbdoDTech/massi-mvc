<div class="cart-info">
    <div class="side-action">
        <a href="payment.php" class="btn btn-main btn-bk">Commande</a>
    </div>
    <?php
    foreach($result as $prod){
        echo '<div class="side-prod br-3 br-rd fx" data-id="'.$prod['id'].'">
                <i class="fa fa-close fa-sm"></i>
                <div class="side-prod--caption">
                    <img src="Admin/uplaod/product/'.$prod['imag'].'" class="res-img">
                </div>
                <div class="side-prod--info fx sa cl">
                    <span class="text-left side-prod--title"><strong>> '.$prod['name'].'</strong> </span>
                    <span class="text-left side-prod--desc">> '.$prod['desc'].'</span>
                    <span class="text-left side-prod--quanti">> Quantitie Commande : '.$prod['qnt'].' Piece</span>
                    <span class="text-left side-prod--price">> Prix Total : '.$prod['price'].' DA </span>
                </div>
            </div>';
    }
    ?>
    <div class="glbl-inf br-3 br-rd">
        <span class="text-left">Prix Total : <span id="tot-price"><?php echo $prods['father']['t-price'] ?></span> DA</span>
    </div>
</div>