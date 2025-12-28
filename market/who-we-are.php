<?php 
/* include html header and init file */
include_once 'inc/templates/header.php';
?>
<body>
    <!-- start landing section -->
    <header class="header-sec-home">
        <?php
            include_once 'inc/templates/uperbar.php';
            include_once 'inc/templates/navbar.php';
        ?>
        <!-- start our welcome header and paragraphe -->
		<div class="inforamtion-head container">
            <h2 class="row-title"> Echrili</h2>
		    <p><?php echo $TageLine['tag_desc'];?></p>
		</div>
    </header>

    <section class="terms container">
        <h3 class="row-title">QUI SOMMES-NOUS? <p class="title-desc">Lorem ipsum dolor sit amet, consectetur.</p></h3>
        <div class="term">
            <p>
                Sogna est une jeune startup qui a pour but de vous faire gagner du temps et vous facilitez la vie au quotidien. Avec Sogna faire les courses n’a jamais été aussi simple et facile.
                Plus besoin de faire les rayons, pousser le chariot ou encore faire la queue pour payer vos achats.
                sogna.com est à votre disposition pour répondre au mieux à vos attentes. Commandez vos produits en quelques clics parmi un large choix de catégories de produits ; alimentaires, cosmétiques, hygiènes, entretiens de maison et plein d’autres.
                Vous serez livré où vous voulez et quand vous voulez..
            </p>
        </div>
        <div class="term">
            <h3 class="row-title">NOTRE OBJECTIF <p class="title-desc">Lorem ipsum dolor sit amet consectetur.</p></h3>
            <p>
                Notre objectif est de fournir la plus large gamme de produits d'épicerie, offrant à tous nos clients une valeur exceptionnelle sans aucun compromis sur la qualité à chaque commande. Notre objectif est de nouer des relations durables avec nos clients.
            </p>
        </div>
        <div class="term">
            <h3>
            <h3 class="row-title">DISPONIBILITÉS <p class="title-desc">Lorem ipsum dolor sit.</p></h3>
            <p>
                Livraison 7j/7 avec plusieurs créneaux horaires au choix, options de paiement à la livraison (par carte ou espèce).
                Nombreux services à disposition : Site Internet, application et service client à l’écoute (en Français et en Arabe).
            </p>
        </div>
    </section>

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