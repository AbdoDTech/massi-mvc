<?php 
if(isset($_GET['content']) && is_string($_GET['content'])){
	/* include html header and init file */
	include_once 'inc/templates/header.php';
	$target = filter_var($_GET['content'], FILTER_SANITIZE_STRING);
	if($target == 'best-sell'){
		/* get products */
		$target = 'prod_ord';
		$title = 'Produit Les Plus Vendu';
		$condition = "WHERE prod_quanti != 0 ORDER BY ".$target." DESC LIMIT ".BIGPAGE;
		$products = $product->selectProducts($condition);
	}elseif($target == 'new-products'){
		/* get products */
		$target = 'add_date';
		$title = 'Nouveau Produit';
		$condition = "WHERE prod_quanti != 0 ORDER BY ".$target." DESC LIMIT ".BIGPAGE;
		$products = $product->selectProducts($condition);
	}else{
		/* get products */
		$target = 'remise';
		$title = 'Les Millieur Offre';
		$condition = "WHERE prod_quanti != 0 ORDER BY ".$target." DESC LIMIT ".BIGPAGE;
		$products = $product->selectProducts($condition);
	}
	$pager = 'offer';
	$order = "DESC";
	$condition = "WHERE prod_quanti != 0 ORDER BY ".$target." ".$order." LIMIT 150";
	$prods = $product->selectProducts($condition);
	$pages = ceil(sizeof($prods) / BIGPAGE);
	?>
	<body>
	    <!-- start landing section -->
	    <header class="header-sec">
	        <?php
	            /******* include uper bar *******/
	            include_once 'inc/templates/uperbar.php'; 
	            /******* include navigation bar *******/
	            include_once 'inc/templates/navbar.php';
			?>
	    </header>

	    <!-- show search resault -->
		<section class="offer">
			<h2 class="offer-header br br-rd">Résultat Pour : <span class="header-target"><?php echo $title; ?></span></h2>
			<div class="fetch-result" data-target="<?php echo $target; ?>">
				<div class="all-products">
				<?php
					foreach($products as $product){
                		require 'inc/panels/product-p.php';
                    } ?>
				</div>
				<?php include_once 'inc/panels/pagination.panel.php'; ?>
			</div>
		</section>

		<!-- Interactive POP-UP show user info -->
	    <div class="pop-up">
	        <div class="in-pop br br-rd">
	            <span class="close"> <i class="fa fa-close fa-lg colored"></i></span>
	            <div id="resault"></div>
	        </div>
	    </div>

    <div class="scroll-up" id="scroll-top">
        <i class="fa fa-angle-double-up"></i>
    </div>
    <!-- fly message -->
    <div id="fly-msg" class="br-rd"></div>

	<?php
	/******* include the footer *******/
	include_once 'inc/templates/footer.php'; 
}else{
	header('location: index');
}
?> 