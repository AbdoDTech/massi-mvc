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
    <!--<div class="undr-cats">
        <span class="br br-rd br-hv show-me-cats"><?php /*echo $title;?><i class="fa fa-caret-down fa-lg"></i></span>
    </div>
    <section class="categories-wrapper">
        <div class="sidebar filter-bar">
            <input type="hidden" id="active-ele" value="<?php echo $target; */?>">
            <ul class="br hidden-cats" id="fixed-side"><?php
            /*foreach($cats as $sous_cat):
                echo '<li class="sous-cat" id="sous-'.$sous_cat['cat_id'].'" data-id="'.$sous_cat['cat_id'].'">'.$sous_cat['cat_name'].'</li>';
            endforeach ;    
            ?></ul>
        </div>
        <div class="categories">
            <div class="filters">
                
            </div>
            <div class="all">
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
                    }*/
                    ?>
                </div>
            </div>
        </div>
    </section>-->

    <section class="categories container fx sb">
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
        <div class="resault-wraper">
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
