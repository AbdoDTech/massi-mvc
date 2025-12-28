<?php 
/* include html header and init file */
include_once 'inc/templates/header.php';

$condition = " WHERE cat_level = '1' ORDER BY cat_view DESC LIMIT 4";
$categorys = $category->selectCategorys('*', $condition);

$condition = "WHERE prod_quanti != 0  ORDER BY remise DESC LIMIT 12";
$best_offre = $product->selectProducts($condition);

$condition = "WHERE prod_quanti != 0  ORDER BY prod_ord DESC LIMIT 12";
$best_sell = $product->selectProducts($condition);

$condition = "WHERE duration > now() AND partner_level = '1' LIMIT 6";
$opartners = $partners->selectPartners($condition);

$condition = "WHERE duration > now() AND partner_level = '2' ORDER BY RAND() LIMIT 6";
$spartners = $partners->selectPartners($condition);
?>
<body>
    <!-- start landing section -->
    <header class="header-sec-home">
        <?php
            include_once 'inc/templates/uperbar.php';
            include_once 'inc/templates/navbar.php';
            include_once 'inc/templates/bottombar.php';
        ?>
        <!-- start our welcome header and paragraphe -->
        <div class="main-intro">
            <div class="land-sec landing-desc">
                <h1><?php echo $TageLine['tag_title'];?></h1>
                <p><?php echo $TageLine['tag_desc'];?></p>
                <div class="action">
                    <a href="#" class="btn btn-main">Commander</a>
                    <a href="#" class="btn btn-orange">Voir plus ></a>
                </div>
            </div>
            <div class="landing-img first-img"><img src="Libs/images/landing/package-delivred.png" alt=""></div>
            <div class="landing-img second-img"><img src="Libs/images/landing/mom-shopping.png" alt=""></div>
        </div>
    </header>
    
    <!-- Start services Section -->
    <section class="services container">
        <h3 class="row-title">Pourquoi vous devriez utiliser Echrili <p class="title-desc">Parce que c'est le meilleur et bien plus encore</p></h3>
        <div class="services-body fx sb">
            <div class="service br-3 br-rd">
                <h3 class="service-head">
                    <img src="Libs/images/services/truck.png"><span>Qui nous sommes</span>
                </h3>
                <p class="service-body">Service livraison 7j/7j de 10h à 2 Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ipsum voluptate libero nam natus sapiente porro.</p>
            </div>
            <div class="service br-3 br-rd">
                <h3 class="service-head">
                    <img src="Libs/images/services/truck.png"><span>Service livraison</span>
                </h3>
                <p class="service-body">Service livraison 7j/7j de 10h à 20h Lorem ipsum dolor, sit amet consectetur adipisicing, elit. Nesciunt placeat enim a necessitatibus.</p>
            </div>
            <div class="service br-3 br-rd">
                <h3 class="service-head">
                    <img src="Libs/images/services/timer.png"><span>gagner du temps</span>
                </h3>
                <p class="service-body">Nous vous ferons gagner du temps Lorem ipsum, dolor sit amet consectetur adipisicing, elit. Saepe quasi ea quo aliquam nostrum excepturi.</p>
            </div>
            <div class="service br-3 br-rd">
                <h3 class="service-head">
                    <img src="Libs/images/services/phone.png"><span>Service client</span>
                </h3>
                <p class="service-body">Assistance téléphonique 24/24 Lorem ipsum, dolor sit amet consectetur, adipisicing elit. Nihil cum deserunt qui quam dolores tempora quasi.</p>
            </div>
        </div>
    </section>

    <!-- Start category Section -->
    <section class="products-row container">
        <div class="row-header">
            <h3 class="row-title">Catégories populaires <p class="title-desc">les plus visité par nos clients</p></h3>
        </div>
        <div class="row-body">
            <?php foreach($categorys as $cat){ ?>
            <div class="cat">
                <a href="category.php?cat=<?php echo $cat['cat_father']; ?>&sous=<?php echo $cat['cat_id']; ?>">
                    <div class="img-cap br-rd br-3">
                        <img src="Admin/uplaod/category/<?php echo $cat['cat_picture']; ?>" alt="<?php echo $cat['cat_name']; ?>" class="res-img">
                    </div>
                    <div class="cat-title"><?php echo $cat['cat_name']; ?></div>
                </a>
            </div>
            <?php } ?>
        </div>
    </section>

    <!-- start discounts section -->
    <section class="products-row container">
        <div class="row-header">
            <h3 class="row-title">Nos Promotions <p class="title-desc">les meilleures réductions sont ici</p></h3>
        </div>

        <div class="row-body">
        <?php
        foreach($best_offre as $product):
            require 'inc/panels/product-p.php';
        endforeach;    
        ?>
        </div>
        <div class="see-more"><a href="offer.php?content=best-offer" class="btn btn-main">Voir Plus</a></div>
    </section>

    <!-- Start partners Section -->
    <section class="products-row container">
        <div class="row-header">
            <h3 class="row-title">Nos Partenaires <p class="title-desc">voicie quelqe marque pour facilite la recherch</p></h3>
        </div>
        <div class="row-body">
            <?php foreach($opartners as $partner){ ?>
            <a href="searche.php?target=<?php echo $partner['partner_brand']; ?>" class="partner fx fc br-3 br-rd">
                <img src="Admin/uplaod/partners/<?php echo $partner['partner_logo']; ?>" class="res-img">
            </a>
            <?php } ?>
            <?php foreach($spartners as $spartner){ ?>
            <a href="searche.php?target=<?php echo $spartner['partner_brand']; ?>" class="partner fx fc br-3 br-rd">
                <img src="Admin/uplaod/partners/<?php echo $spartner['partner_logo']; ?>" class="res-img">
            </a>
            <?php } ?>
        </div>
    </section>

    <!-- Start best sell Section -->
    <section class="products-row container">
        <div class="row-header">
            <h3 class="row-title">Les Plus Vendus <p class="title-desc">les choix des clients</p></h3>
        </div>

        <div class="row-body">
        <?php
        foreach($best_sell as $product):
            require 'inc/panels/product-p.php';
        endforeach;    
        ?>
        </div>
        <div class="see-more"><a href="offer.php?content=best-sell" class="btn btn-main">Voir Plus</a></div>
    </section>

<!--    <section class="client-rev">
        <h2 class="section-header client-header">Témoignages De Nos Clients</h2>
        <div class="container">
            <div class="slider">
                <div class="slider-content">
                    <?php
                    $condit/* = " WHERE type = 'review' AND status = 'aproved' ORDER BY RAND() LIMIT 6";
                    $reviews = $review->selectReviews($condit);
                    foreach($reviews as $review){ ?>
                        <div class="review br br-rd br-hv">
                            <div class="review-caption">
                                <img src="upload/user.png" alt="client" class="squar-img">
                                <span class="client-name"><?php echo $review['name']?></span>
                            </div>
                            <div class="review-content">
                                <h4><?php/* echo $review['subject']; ?></h4>
                                <p><?php echo $review['content']; ?></p>
                                <span><?php echo $review['recieve_date']; ?></span>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <?php/* include 'inc/forms/opinion-form.php'; */?>
        </div>
    </section> 
-->

<?php
/******* include the footer *******/
include_once 'inc/templates/footer.php';  
?> 