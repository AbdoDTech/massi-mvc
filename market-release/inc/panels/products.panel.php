<?php 
if(empty($respons)){
    echo '<div class="empty-cat br-rd">Il n\'y a aucun de produit dans cette catégorie</div>';
}else{
    foreach($respons as $product){
        require 'product-p.php';
    }
}
?>