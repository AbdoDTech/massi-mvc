<div class="side-action">
    <a href="payment.php" class="btn btn--green text-center br-rd ordring btn-side">Commande</a>
</div>
<?php
foreach($result as $prod){
    echo '<div class="side-prod br br-rd" data-id="'.$prod['id'].'">
            <i class="fa fa-close fa-sm"></i>
            <div class="side-prod--caption">
                <img src="Admin/uplaod/product/'.$prod['imag'].'" class="squar-img">
            </div>
            <div class="side-prod--info">
                <span class="text-left side-prod--title"><strong>> '.$prod['name'].'</strong> </span>
                <span class="text-left side-prod--desc">> '.$prod['desc'].'</span>
                <span class="text-left side-prod--quanti">> Quantitie Commande : '.$prod['qnt'].' Piece</span>
                <span class="text-left side-prod--price">> Prix Total : '.$prod['price'].' DA </span>
            </div>
        </div>';
}
?>
<div class="side-prod br br-rd glbl-inf">
    <span class="text-left">Prix Total : <span id="tot-price"><?php echo $prods['father']['t-price'] ?>DA</span></span>
</div>