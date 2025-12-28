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
			?>
	    </header>
		
		<!-- show search resault -->
		<section class="search">
			<h2 class="search-header br br-rd">Résultat Pour : <span class="header-target"><?php echo $target; ?></span></h2>
			<div class="filter-panel br br-rd">
                <div class="sorting">
                    <label>Tri Par : </label>
                    <select name="sort" class="inpt-sort search-sort" id="sort">
                          <option value="prod_ord DESC">Meilleure Vente</option>
                          <option value="prod_sell ASC">Prix : de bas en haut</option>
                          <option value="prod_sell DESC">Prix : de haut en bas</option>
                          <option value="remise ASC">Remise : de bas en haut</option>
                          <option value="remise DESC">Remise : de haut en bas</option>
                          <option value="weight ASC">Poid : de bas en haut</option>
                          <option value="weight DESC">Poid : de haut en bas</option>
                          <option value="prod_desc ASC">A -> Z</option>
                          <option value="prod_desc DESC">Z -> A</option>
                    </select>
                </div>
			</div>
			<div class="fetch-result" data-target="<?php echo $target; ?>">
				<div class="all-products">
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

