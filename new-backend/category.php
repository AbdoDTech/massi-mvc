<?php 
/* include html header and init file */
include_once 'inc/templates/header.php';

if(!isset($_GET['cat']) && !isset($_GET['sous'])){
    header('location: category.php?cat=2');
    die();
}elseif(isset($_GET['cat']) && !isset($_GET['sous']) && is_numeric($_GET['cat'])){
    /* select categorys id */
    $condition = "WHERE `cat_father` = {$_GET['cat']}";
    $catsId = $category->selectCategorys('cat_id',$condition);
    /* convert ids array to string */
    $catsId = array_column($catsId, 'cat_id');
    $catsString = implode(', ', $catsId);
    /* create product selecting query */
    $query = "WHERE `prod_cat` IN (".$catsString.") AND prod_quanti != 0 ORDER BY RAND()";
    $title = $category->selectCategory($_GET['cat']);
}elseif(isset($_GET['cat']) && isset($_GET['sous']) && is_numeric($_GET['cat']) && is_numeric($_GET['sous'])){
    $query = "WHERE `prod_cat` = {$_GET['sous']} AND prod_quanti != 0";
    $title = $category->selectCategory($_GET['sous']);
}

$condition = "WHERE `cat_father` = {$_GET['cat']}";
$categorys = $category->selectCategorys('*',$condition);

$query .= " limit ".BIGPAGE;
$products = $product->selectProducts($query);
$products = $products == 0 ? 'Il n\'y a aucun de produit dans cette catégorie' : $products;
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

    <section class="categories container fx sb">
        <div class="filter-bar br-3 br-rd">
            <ul>
                <h3>Category</h3>
                <?php
                    foreach ($categorys as $mycat) {
                        echo '<li><input type="radio" name="cat" class="filter" data-action="'.$mycat['cat_id'].'" data-type="category"> '.$mycat['cat_name'].'</li>';
                    }
                ?>
            </ul>
            <ul>
                <h3>Brand</h3>
                <?php 
                    if(is_array($products)){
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
                <span class="br-rd dc-filter" data-type="cat" data-val="<?=$title['cat_id'];?>"> <?=$title['cat_name'];?></span>
            </div>
            <div class="category-product-row" id="products-box">
                <?php 
                if(is_string($products)){
                    echo $products;
                }else{
                    foreach($products as $product){
                        require 'inc/panels/product-p.php';
                    }
                }
                ?>
            </div>
        </div>
    </section>

<?php

/******* include the footer *******/
include_once 'inc/templates/footer.php';
?>
