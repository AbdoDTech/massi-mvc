<?php 
include_once 'inc/templates/header.php';
$limit = BIGPAGE;
if($_SERVER['REQUEST_METHOD'] == 'POST' && is_string($_POST['search'])){
	/* include html header and init file */
	$target = filter_var($_POST['search'], FILTER_SANITIZE_STRING);
	$result = $product->selectForSearch($target, $limit);
}elseif($_SERVER['REQUEST_METHOD'] == 'GET' && is_string($_GET['target'])){
	$target = filter_var($_GET['target'], FILTER_SANITIZE_STRING);
	$result = $product->selectForSearch($target, $limit);
}
$pager = 'search';
$order = "prod_sell DESC";
$prods = $product->selectForSearch($target, 150);
$pages = is_array($prods['content']) ? ceil(sizeof($prods['content']) / BIGPAGE) : 1;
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
		<section class="searche fx sb container">
	        <div class="filter-bar br-3 br-rd">
	            <ul>
	                <h3>Category</h3>
	                <?php
	                	if($result['status'] == 1){
	                		$categorys = array('');
		                	$c = 0;
		                	foreach ($result['content'] as $product) {
		                		$category_id = $product['prod_cat'];
		                		if(!in_array($category_id, $categorys) && $c < 5){
		                			$cat = $category->selectCategory($category_id);
									echo '<li><input type="radio" name="cat" class="filter" data-action="'.$cat['cat_id'].'" data-type="category"> '.$cat['cat_name'].'</li>';
									$c++;							
		                		}
		                		array_push($categorys, $category_id);
		                	}
	                	}
	                ?>
	            </ul>
	            <ul>
	                <h3>Brand</h3>
	                <?php 
                		if($result['status'] == 1){
                			$brands = array('');
		                	$b = 0;
		                	foreach ($result['content'] as $product) {
		                		$brand = $product['brand'];
		                		if(!in_array($brand, $brands) && $b < 5){
									echo '<li><input type="radio" name="brand" class="filter" data-action="'.$brand.'" data-type="brand"> '.$brand.'</li>';
									$b++;							
		                		}
		                		array_push($brands, $brand);
		                	}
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
			<div class="resault-wraper" data-target="<?php echo $target; ?>">
	            <div class="filters fx">
	                <span class="show-filter-bar br-rd"><i class="fa fa-align-left fa-lg"></i></span>
	                <span class="br-rd dc-filter" data-type="search" data-val="<?=$target;?>"> <?=$target;?></span>
	            </div>
				<div class="category-product-row" id="products-box">
					<?php
					if($result['status'] == 1){
						foreach($result['content'] as $product){
	                		require 'inc/panels/product-p.php';
	                    } ?>
	                	
						<?php
					}else {
						echo '<div class="err-msg br-rd">'.$result['content'].'</div>';
					}
					?>
				</div>
				<?php if($pages > 1){
					include_once 'inc/panels/pagination.panel.php';
				} ?>
			</div>
		</section>
    
	<?php /******* include the footer *******/
	include_once 'inc/templates/footer.php';

