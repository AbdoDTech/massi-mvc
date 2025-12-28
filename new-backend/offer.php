<?php 
if(isset($_GET['content']) && is_string($_GET['content'])){
	/* include html header and init file */
	include_once 'inc/templates/header.php';
	$target = filter_var($_GET['content'], FILTER_SANITIZE_STRING);
	if($target == 'best-sell'){
		/* get products */
		$target = 'prod_ord';
		$condition = "WHERE prod_quanti != 0 ORDER BY ".$target." DESC LIMIT ".BIGPAGE;
		$products = $product->selectProducts($condition);
	}else{
		/* get products */
		$target = 'remise';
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
            	include_once 'inc/templates/bottombar.php';
			?>
	    </header>

	    <!-- show search resault -->
		<section class="offer fx sb container">
	        <div class="filter-bar br-3 br-rd">
	            <ul>
	                <h3>Category</h3>
	                <?php
                		$categorys = array('');
	                	$c = 0;
	                	foreach ($products as $product) {
	                		$category_id = $product['prod_cat'];
	                		if(!in_array($category_id, $categorys) && $c < 5){
	                			$cat = $category->selectCategory($category_id);
								echo '<li><input type="radio" name="cat" class="filter" data-action="'.$cat['cat_id'].'" data-type="category"> '.$cat['cat_name'].'</li>';
								$c++;							
	                		}
	                		array_push($categorys, $category_id);
	                	}
	                	
	                ?>
	            </ul>
	            <ul>
	                <h3>Brand</h3>
	                <?php 
            			$brands = array('');
	                	$b = 0;
	                	foreach ($products as $product) {
	                		$brand = $product['brand'];
	                		if(!in_array($brand, $brands) && $b < 5){
								echo '<li><input type="radio" name="brand" class="filter" data-action="'.$brand.'" data-type="brand"> '.$brand.'</li>';
								$b++;							
	                		}
	                		array_push($brands, $brand);
	                	}
	                ?>
	                
	            </ul>
	            <ul>
	                <h3>Prix</h3>
	                <li><input type="radio" name="price" class="filter" data-action="prod_sell-ASC" data-type="price"> Lower to Heighr</li>
	                <li><input type="radio" name="price" class="filter" data-action="prod_sell-DESC" data-type="price"> Heigher to Lower</li>
	                <li><input type="radio" name="price" class="filter" data-action="remise-DESC" data-type="price"> Remise</li>
	            </ul>
	        </div>
			<div class="resault-wraper">
	            <div class="filters fx">
	                <span class="show-filter-bar br-rd"><i class="fa fa-align-left fa-lg"></i></span>
	                <span class="br-rd dc-filter" data-type="offer" data-val="<?=$target;?>"> <?=$target;?></span>
	            </div>
				<div class="category-product-row" id="products-box">
				<?php
					foreach($products as $product){
                		require 'inc/panels/product-p.php';
                    } ?>
				</div>
				<?php include_once 'inc/panels/pagination.panel.php'; ?>
			</div>
		</section>

	<?php
	/******* include the footer *******/
	include_once 'inc/templates/footer.php'; 
}else{
	header('location: index');
}
?> 