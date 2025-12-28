 <?php 
if(isset($_GET['id']) && is_numeric($_GET['id'])){
	/* include html header and init file */
	include_once 'inc/templates/header.php';
	$id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
	$prod = $product->selectProduct($id);
	?>
	<body>
	    <!-- start landing section -->
	    <header class="header-sec-home">
	        <?php
	            include_once 'inc/templates/uperbar.php';
	            include_once 'inc/templates/navbar.php';
	            include_once 'inc/templates/bottombar.php';
	        ?>
	    </header>

	    <?php
	    if($prod == 0){
	    	echo '<h2 class="text-center">Ce Produits nexist pas </h2>'; 
		}else{ 
			$catId = $prod['prod_cat'];
			$cat = $category->selectCategory($catId);

			/* select suggestions */
			$condition = "WHERE `prod_id` != '$id' AND `prod_cat` = '$catId' ORDER BY remise DESC LIMIT 12";
			$suggestions = $product->selectProducts($condition);
			?>
			<section class="fetch-product container fx sb">
		    	<div class="product br-3 br-rd fx sb">
		    		<div class="product-image"><img src="Admin/uplaod/product/<?=$prod['prod_img'];?>" class="res-img"></div>
			    	<ul class="product-info">
			    		<li class="product-name"><h3><?=$prod['prod_name'].' '.$prod['prod_desc'];?></h3></li>
			    		<li class="product-category">Ctegorie: <?=$cat['cat_name'];?></li>
			    		<li class="product-qnt">Quantitie Valable: <?=$prod['prod_quanti'];?> Piece</li>
			    		<li class="product-price">Prix De Vent: <?=$prod['prod_sell'];?>DA</li>
			    		<li class="product-discount">La Remise: <?=$prod['remise'];?>%</li>
			    		<li class="product-action fx">
							<div class="inpt-action fx br-rd">
								<i class="fa fa-minus change-qnt-val"></i>
								<input type="text" name="quanti" class="inpt val-inpt new-qnt" value="1">
								<i class="fa fa-plus change-qnt-val"></i>
							</div>
            				<input type="hidden" class="his-id" data-id="<?=$prod['prod_id'];?>">
			    			<div class="btn btn-main btn-bk add-to-cart buy-product">Ajouter Au Panier</div>
			    		</li>
			    	</ul>
		    	</div>
		    	<div class="space br-rd br-3"><img src="Libs/images/pub/pepsi.jpg" alt="" class="res-img"></div>
		    </section>
		    <!-- start discounts section -->
		    <section class="products-row container">
		        <div class="row-header text-center">
		            <h3 class="row-title">Produit semlaire</h3>
		        </div>

		        <div class="row-body">
		        <?php
		        foreach($suggestions as $product):
		            require 'inc/panels/product-p.php';
		        endforeach;    
		        ?>
		        </div>
		        <div class="see-more"><a href="offer.php?content=best-offer" class="btn btn-main">Voir Plus</a></div>
		    </section>
	    <?php } ?>


	<?php
	/******* include the footer *******/
	include_once 'inc/templates/footer.php';  
}else {
	header('location: index.php');
}
?>