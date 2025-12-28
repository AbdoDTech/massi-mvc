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
    </header>

    <section class="faq-sec container fx sb">
        <h2 class="sec-head text-center">Foire aux questions (FAQ)</h2>
        <div class="new-qst br-3 br-rd">
            <h3 class="text-center form-head">Avez-vous une autre question ?</h3>
            <form class="qst-form" id="new-qst">
                <div class="inpt-area">
                    <i class="fa fa-at fa-lg inpt-i"></i>
                    <input type="email" name="email" class="inpt" value="" placeholder="Tapez votre E-mail *">
                </div>
                <div class="inpt-area">
                    <i class="fa fa-user fa-lg inpt-i"></i>
                    <input type="text" name="name" class="inpt" value="" placeholder="Tapez votre Nom">
                </div>
                <div class="inpt-area">
                    <i class="fa fa-info-circle fa-lg inpt-i"></i>
                    <input type="text" name="title" class="inpt" value="" placeholder="Tapez votre Question">
                </div>
                <div class="inpt-area">
                    <i class="fa fa-comment fa-lg inpt-i"></i>
                    <textarea placeholder="Écrivez l'explication" class="inpt"></textarea>
                </div>
                <input type="submit" name="update" value="Envoyer" class="btn btn-main btn-bk new-qst-btn">
                <div class="result text-center br-rd" id="result"></div>
            </form>
        </div>
        <ul class="faq br-3 br-rd">
            <li class="faq-el">
                <span class="qst">Q1. Puis-je savoir plus sur votre entreprise?<i class="fa fa-arrow-circle-down fa-lg"></i></span>
                <ul class="asr">
                    <li>
                        sogna.com est une entreprise spécialisée dans la livraison de courses à domicile, qui vous propose un large choix parmi plusieurs catégories; produits alimentaires, légumes, fruits, pet bien plus encore.
                    </li>
                    <li>disponible aussi comme application sur play store.</li>
                    <li>Pour plus d’informations veuillez télécharger notre application android.</li>
                </ul>
            </li>
            <li class="faq-el">
                <span class="qst">Q2. Quelles sont les services que vous proposez?<i class="fa fa-arrow-circle-down fa-lg"></i></span>
                <ul class="asr">
                    <li>Nous proposons un service de livraison à domicile pour toutes vos courses au quotidien “légume, viande, produit alimentaire, produit d’hygiène, produit d’entretien,..etc”.</li>
                </ul>
            </li>
            <li class="faq-el">
                <span class="qst">Q3. Par quel moyens je peux payer?<i class="fa fa-arrow-circle-down fa-lg"></i></span>
                <ul class="asr">
                    <li>
                        Le paiement se fait en espèce à la livraison de vos courses, le montant sera mentionné sur votre facture qui vous sera remise par notre livreur.
                    </li>
                    <li>Nous proposerons bientôt le paiement à la livraison par TPE.</li>
                </ul>
            </li>
            <li class="faq-el">
                <span class="qst">Q4. Quels sont les frais de la livraison?<i class="fa fa-arrow-circle-down fa-lg"></i></span>
                <ul class="asr">
                    <li>Nous avons 3 types de livraison:</li>
                    <li>• une livraison standard à 500 da</li>
                    <li>• Une livraison rapide à 800 da</li>
                </ul>
            </li>
            <li class="faq-el">
                <span class="qst">Q5. Votre service est disponible sur quelles régions?<i class="fa fa-arrow-circle-down fa-lg"></i></span>
                <ul class="asr">
                    <li>La livraison se fait uniquement sur la région de setif pour le moment.</li>
                    <li>Nous comptons élargir le secteur, restez connectés sur notre page Facebook pour suivre toutes nos nouveautés.</li>
                </ul>
            </li>
            <li class="faq-el">
                <span class="qst">Q6. Comment ça marche/comment peut-on commander?<i class="fa fa-arrow-circle-down fa-lg"></i></span>
                <ul class="asr">
                    <li>1- Il suffit de vous conecter sur notre site web ou telecharger notre application sur le play store.</li>
                    <li>2- Sélectionnez parmi nos catégories les produits que vous voulez et les ajouter à votre panier.</li>
                    <li>3- Remplir vos informations.</li>
                    <li>4- Choisir votre type de livraison.</li>
                    <li>5- Il ne vous reste qu’à attendre votre livreur.</li>
                </ul>
            </li>
            <li class="faq-el">
                <span class="qst">Q7. Quelles sont vos heures de livraisons /quelles sont vos disponibilités?<i class="fa fa-arrow-circle-down fa-lg"></i></span>
                <ul class="asr">
                    <li>• Pour la livraison standard : nos livraisons commencent à partir de 16h jusqu’à 22h.</li>
                    <li>• Pour la livraison rapide : nos livraisons se feront à 3h après la commande avec une limite de poids.</li>
                </ul>
            </li>
            <li class="faq-el">
                <span class="qst">Q8. Quels types de produits vous livrez?<i class="fa fa-arrow-circle-down fa-lg"></i></span>
                <ul class="asr">
                    <li>Nous livrons les légumes, fruits, viande, produits alimentaires, produits d’hygiène et d’entretien.</li>
                </ul>
            </li>
            <li class="faq-el">
                <span class="qst">Q9. Est-ce que je peux récupérer moi même mes achats?<i class="fa fa-arrow-circle-down fa-lg"></i></span>
                <ul class="asr">
                    <li>Effectivement cela est possible, référez vous à l’adresse suivante: https://maps.app.goo.gl/kQ1kHvyEnxQn76NA9.</li>
                    <li>Nous envisageons de vous proposer d’autres points de livraison, suivez-nous et restez branchés sur notre page Facebook.</li>
                </ul>
            </li>
            <li class="faq-el">
                <span class="qst">Q10. Avez-vous un service client à contacter?<i class="fa fa-arrow-circle-down fa-lg"></i></span>
                <ul class="asr">
                    <li>Vous pouvez nous contacter tous les jours de la semaine, nous assurons un service de livraison 7j/7j.</li>
                    <li>Pour plus de renseignements contactez-nous sur les numéros suivants :</li>
                    <li>– 0540219236</li>
                </ul>
            </li>
        </ul>
    </section>

<?php
/******* include the footer *******/
include_once 'inc/templates/footer.php'; 
?> 