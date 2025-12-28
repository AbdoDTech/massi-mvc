<div class="cart-info">
    <div class="side-action">
        <a href="payment.php" class="btn btn-main btn-bk">Commande</a>
    </div>
    <?php
    foreach($result as $prod){
        $desc = strlen($prod['desc']) > 30 ? substr($prod['desc'], 0, 28).'...' : $prod['desc'];
        echo '<div class="side-prod br-3 br-rd fx" data-id="'.$prod['id'].'">
                    <i class="fa fa-close fa-sm"></i>
                    <div class="side-prod--caption">
                        <img src="Admin/uplaod/product/'.$prod['imag'].'" class="res-img">
                    </div>
                    <div class="side-prod--info">
                        <span class="info-row side-prod--title">><strong>'.$prod['name'].'</strong> </span>
                        <span class="info-row side-prod--desc">><strong id="name">'.$desc.'</strong> </span>
                        <span class="info-row side-prod--quanti">> Quantitie Commande : <span id="qnt">'.$prod['qnt'].'</span> Piece</span>
                        <span class="info-row side-prod--price">> Prix Total : <span id="price">'.$prod['price'].'</span> DA</span>
                    </div>
                </div>';
    }
    ?>
    <div class="glbl-inf br-3 br-rd">
        <span class="text-left">Prix Total : <span id="tot-price"><?php echo $prods['father']['t-price'] ?></span> DA</span>
    </div>
</div>