<?php 
/* include html header and init file */
include_once 'inc/templates/header.php';

if(isset($_GET['cat']) && !isset($_GET['sous']) && is_numeric($_GET['cat'])){
    $cat = $category->fetchCategorys($_GET['cat']);
    $target = $cat['cats'][0]['cat_id'];
}elseif(isset($_GET['cat']) && isset($_GET['sous']) && is_numeric($_GET['cat']) && is_numeric($_GET['sous'])){
    $cat = $category->fetchCategorys($_GET['cat'], $_GET['sous']);
    $target = $cat['sous'];
}else{
    $cat = $category->fetchCategorys();
    $target = $cat['cats'][0]['cat_id'];
}
/* pagination */
$pager = 'category';
$limit = PERPAGE;
$element = $product->selectProducts("WHERE prod_cat = ".$target." AND prod_quanti != 0");
$pages = ceil(sizeof($element) / $limit);
$order = "prod_quanti DESC";
/* select products */
$condition = " WHERE prod_cat = ".$target." AND prod_quanti != 0 ORDER BY ".$order." LIMIT ".$limit;
$ifprods = $product->selectProducts($condition);
$prods = empty($ifprods) ? '<div class="empty-cat br-rd">Il n\'y a aucun de produit dans cette catégorie</div>' : $ifprods;
/* categories for sidebar */
$title = $cat['father']['cat_name'];
$cats = $cat['cats'];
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
    <div class="undr-cats">
        <span class="br br-rd br-hv show-me-cats"><?php echo $title;?><i class="fa fa-caret-down fa-lg"></i></span>
    </div>
    <section class="cat-content">
        <div class="cat-content-sidebar">
            <input type="hidden" id="active-ele" value="<?php echo $target; ?>">
            <ul class="br hidden-cats" id="fixed-side"><?php
            foreach($cats as $sous_cat):
                echo '<li class="sous-cat" id="sous-'.$sous_cat['cat_id'].'" data-id="'.$sous_cat['cat_id'].'">'.$sous_cat['cat_name'].'</li>';
            endforeach ;    
            ?></ul>
        </div>
        <div class="cat-content-products">
            <div class="filter-panel br br-rd">
                <div class="sorting">
                    <label>Tri Par : </label>
                    <select name="sort" class="inpt-sort cat-sort" id="sort">
                          <option value="best sell">Meilleure Vente</option>
                          <option value="prod_sell ASC">Prix : de bas en haut</option>
                          <option value="prod_sell DESC">Prix : de haut en bas</option>
                          <option value="remise ASC">Remise : de bas en haut</option>
                          <option value="remise DESC">Remise : de haut en bas</option>
                          <option value="weight ASC">Poid : de bas en haut</option>
                          <option value="weight DESC">Poid : de haut en bas</option>
                          <option value="prod-desc ASC">A -> Z</option>
                          <option value="prod-desc DESC">Z -> A</option>
                    </select>
                </div>
            </div>
            <div class="all-products">
                <?php 
                if(is_string($prods)){
                    echo $prods;
                }else{
                    foreach($prods as $product){
                        require 'inc/panels/product-p.php';
                    }
                    if(sizeof($element) > 15){
                        include_once 'inc/panels/pagination.panel.php';
                    }
                }
                ?>

            </div>
        </div>
    </section>

    <!-- Interactive POP-UP show user info -->
    <div class="pop-up">
        <div class="in-pop br br-rd">
            <span class="close"> <i class="fa fa-close fa-lg colored"></i></span>
            <div id="resault"></div>
        </div>
    </div>
    <!-- fly message -->
    <div id="fly-msg" class="br-rd"></div>

<?php

/******* include the footer *******/
include_once 'inc/templates/footer.php';
?>
