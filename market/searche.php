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
$pages = ceil(sizeof($prods['content']) / BIGPAGE); 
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
	                <li><input type="radio"> category 1</li>
	                <li><input type="radio"> category 2</li>
	                <li><input type="radio"> category 3</li>
	            </ul>
	            <ul>
	                <h3>Brand</h3>
	                <li><input type="radio"> Brand 1</li>
	                <li><input type="radio"> Brand 2</li>
	                <li><input type="radio"> Brand 3</li>
	            </ul>
	            <ul>
	                <h3>Price</h3>
	                <li><input type="radio"> Lower to Heighr</li>
	                <li><input type="radio"> Heigher to Lower</li>
	                <li><input type="radio"> Discount</li>
	            </ul>
	        </div>
			<div class="resault-wraper" data-target="<?php echo $target; ?>">
	            <div class="filters fx">
	                <span class="show-filter-bar br-rd"><i class="fa fa-align-left fa-lg"></i></span>
	                <span class="br-rd">Category 2 <i class="fa fa-close"></i></span>
	                <span class="br-rd">Category 3 <i class="fa fa-close"></i></span>
	                <span class="br-rd">Brand 1 <i class="fa fa-close"></i></span>
	                <span class="br-rd">Brand 2 <i class="fa fa-close"></i></span>
	                <span class="br-rd">Brand 3 <i class="fa fa-close"></i></span>
	            </div>
				<div class="category-product-row">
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
				<?php if(sizeof($prods['content']) > 30){
					include_once 'inc/panels/pagination.panel.php';
				} ?>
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
    
	<?php /******* include the footer *******/
	include_once 'inc/templates/footer.php';

