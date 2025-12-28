<?php
foreach($allProd as $prod){
    echo '<div class="side-prod" data-id="'.$prod['detail_id'].'">
            <i class="fa fa-close fa-sm"></i>
            <div class="side-prod--caption">
                <img src="Admin/uplaod/product/'.$prod['prod_img'].'" class="squar-img">
            </div>
            <div class="side-prod--info">
                <span class="text-left side-prod--title">><strong id="name"> '.$prod['prod_name'].'</strong> </span>
                <span class="text-left side-prod--desc">> '.$prod['prod_desc'].'</span>
                <span class="text-left side-prod--quanti">> Quantitie Commande : <span id="qnt">'.$prod['detail_quanti'].'</span> Piece</span>
                <span class="text-left side-prod--price">> Prix Total : <span id="price">'.$prod['total_price'].'</span> DA</span>
            </div>
        </div>';
}
?>