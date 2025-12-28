<?php 
/* include html header and init file */
include_once 'inc/templates/header.php';

$condition = " WHERE cat_level = '1' ORDER BY cat_view DESC LIMIT 4";
$categorys = $category->selectCategorys($condition);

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

        ?>
        <!-- start our welcome header and paragraphe -->
        <div class="main-intro">
            <div class="land-sec landing-desc">
                <h1><?php echo $TageLine['tag_title'];?></h1>
                <p><?php echo $TageLine['tag_desc'];?></p>
                <div class="action">
                    <a href="#" class="btn btn--green">Commander</a>
                    <a href="#" class="btn btn--orange">Voir plus ></a>
                </div>
            </div>
            <div class="land-sec landing-img second-sec"><img src="Libs/images/landing/man-shopping.png" alt=""></div>
            <div class="land-sec landing-img"><img src="Libs/images/landing/mom-shopping.png" alt=""></div>
        </div>
    </header>
    
    <!-- Start explain Section -->
    <section class="services container">
        <h2 class="section-header">Qui nous sommes et ce que nous fournissons</h2>
        <div class="services-body">
            <div class="service br br-rd">
                <h3 class="service-head">
                    <img src="Libs/images/presntation/truck.png"><span>Qui nous sommes</span>
                </h3>
                <p class="service-body">Service livraison 7j/7j de 10h à 2 Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ipsum voluptate libero nam natus sapiente porro.</p>
            </div>
            <div class="service br br-rd">
                <h3 class="service-head">
                    <img src="Libs/images/presntation/truck.png"><span>Service livraison</span>
                </h3>
                <p class="service-body">Service livraison 7j/7j de 10h à 20h Lorem ipsum dolor, sit amet consectetur adipisicing, elit. Nesciunt placeat enim a necessitatibus.</p>
            </div>
            <div class="service br br-rd">
                <h3 class="service-head">
                    <img src="Libs/images/presntation/timer.png"><span>gagner du temps</span>
                </h3>
                <p class="service-body">Nous vous ferons gagner du temps Lorem ipsum, dolor sit amet consectetur adipisicing, elit. Saepe quasi ea quo aliquam nostrum excepturi.</p>
            </div>
            <div class="service br br-rd">
                <h3 class="service-head">
                    <img src="Libs/images/presntation/phone.png"><span>Service client</span>
                </h3>
                <p class="service-body">Assistance téléphonique 24/24 Lorem ipsum, dolor sit amet consectetur, adipisicing elit. Nihil cum deserunt qui quam dolores tempora quasi.</p>
            </div>
        </div>
    </section>

    <!-- Start Products Section -->
    <section class="products container">
        <div class="categorys">
            <div class="cats-header">
                <h3>Catégories populaires:</h3>
            </div>
            <div class="cats-body">
                <?php foreach($categorys as $cat){ ?>
                <div class="cat">
                    <a href="category.php?cat=<?php echo $cat['cat_father']; ?>&sous=<?php echo $cat['cat_id']; ?>">
                        <figure class="cat-img br br-rd br-hv">
                            <img src="Admin/uplaod/category/<?php echo $cat['cat_picture']; ?>" alt="<?php echo $cat['cat_name']; ?>">
                        </figure>
                        <span class="cat-title"><?php echo $cat['cat_name']; ?></span>
                    </a>
                </div>
                <?php } ?>
            </div>
        </div>

        <div class="by-filter">
            <div class="by-filter--header">
                <h3>Nos  Promotions:</h3>
                <a href="offer.php?content=best-offer"><i class="fa fa-plus fa-lg colored"></i></a>
            </div>

            <div class="by-filter--body">
                <?php
                    foreach($best_offre as $product):
                        require 'inc/panels/product-p.php';
                    endforeach;    
                ?>
            </div>
        </div>

        <div class="by-filter">
            <div class="by-filter--header">
                <h3>Les Plus Vendus:</h3>
                <a href="offer.php?content=best-sell"> <i class="fa fa-plus fa-lg colored"></i></a>
            </div>

            <div class="by-filter--body">
            <?php
                foreach($best_sell as $product):
                    require 'inc/panels/product-p.php';
                endforeach;    
            ?>
            </div>
        </div>

    </section>

    <!-- Start partners Section -->
    <section class="partners">
        <h2 class="section-header">Nos Partenaires</h2>
        <div class="container partners-info">
            <?php foreach($opartners as $partner){ ?>
            <a href="searche.php?target=<?php echo $partner['partner_brand']; ?>" class="partner br br-rd br-hv">
                <img src="Admin/uplaod/partners/<?php echo $partner['partner_logo']; ?>">
            </a>
            <?php } ?>
            <?php foreach($spartners as $spartner){ ?>
            <a href="searche.php?target=<?php echo $spartner['partner_brand']; ?>" class="partner br br-rd br-hv">
                <img src="Admin/uplaod/partners/<?php echo $spartner['partner_logo']; ?>">
            </a>
            <?php } ?>
        </div>
    </section>

    <section class="client-rev">
        <h2 class="section-header client-header">Témoignages De Nos Clients</h2>
        <div class="container">
            <div class="slider">
                <div class="slider-content">
                    <?php
                    $condit = " WHERE type = 'review' AND status = 'aproved' ORDER BY RAND() LIMIT 6";
                    $reviews = $review->selectReviews($condit);
                    foreach($reviews as $review){ ?>
                        <div class="review br br-rd br-hv">
                            <div class="review-caption">
                                <img src="upload/user.png" alt="client" class="squar-img">
                                <span class="client-name"><?php echo $review['name']?></span>
                            </div>
                            <div class="review-content">
                                <h4><?php echo $review['subject']; ?></h4>
                                <p><?php echo $review['content']; ?></p>
                                <span><?php echo $review['recieve_date']; ?></span>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <?php include 'inc/forms/opinion-form.php'; ?>
        </div>
    </section>

    <!-- Interactive POP-UP show user info -->
    <div class="pop-up">
        <div class="in-pop br br-rd">
            <span class="close"> <i class="fa fa-close fa-lg colored"></i></span>
            <div id="resault"></div>
        </div>
    </div>
    <!-- scroll to top button -->
    <div class="scroll-up" id="scroll-top">
        <i class="fa fa-angle-double-up"></i>
    </div>
    <!-- fly message -->
    <div id="fly-msg" class="br-rd"></div>

<?php
/******* include the footer *******/
include_once 'inc/templates/footer.php'; 
?> 