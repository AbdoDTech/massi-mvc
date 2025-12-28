<div class="uper-bar-holder">
    <div class="uper-bar" id="uper-bar">
        <div class="container fx sb">
            <!-- Company Logo -->
            <div class="logo-box">
                <a href="index.php"><h2 class="logo">Echrili</h2></a>
            </div>

            <!-- search engine -->
            <form class="search-box fx fc" method="post" action="searche.php">
                <input type="search" name="search" class="inpt" placeholder="rechercher un produit...">
                <button type="submit" name="submit" value="" class="sending btn btn-orange"><i class="fa fa-search fa-lg"></i></button>
            </form> 
        
            <!-- info buttons -->
            <div class="c-info-box fx fe">

                <!-- cart info -->
                <div class="order drop-down glob" data-type="Command" data-user="<?php echo $client_id; ?>">
                    <i class="fa fa-cart-plus fa-lg br-rd drop-link client-cart"><span class="noti" id="ord-noti">0</span></i>
                    <ul class="not-content larg br br-rd drop-list hidden check-order"></ul>
                </div>

                <!-- user info -->
                <?php if(isset($_SESSION['user']) && $_SESSION['is_logged'] == TRUE){
                    echo '<div class="client drop-down glob" data-type="user-panel" data-user="'.$client_id.'">
                            <i class="fa fa-user fa-lg drop-link br-rd"></i>
                            <ul class="drop-list hidden">
                                <a href="profil.php"><li class="list-item">Profil</li></a>
                                <a href="profil.php?content=orders"><li class="list-item">Command</li></a>
                                <a href="profil.php?content=wish-list"><li class="list-item">Wish List</li></a>
                                <a href="profil.php?content=info"><li class="list-item">Mes Information</li></a>
                                <a href="payment.php"><li class="list-item">Paiement</li></a>
                                <a href="category.php"><li class="list-item">Catégorie</li></a>
                                <a href="index.php?logout=yes"><li class="list-item">Déconnexion</li></a>
                            </ul>
                         </div>';
                }else {
                    echo '<div class="client drop-down glob" data-type="user-panel" data-user="'.$client_id.'">
                            <i class="fa fa-user fa-lg drop-link br-rd"></i>
                            <ul class="drop-list hidden">
                                <a href="login.php?form=login"><li class="list-item">Connecter</li></a>
                                <a href="login.php?form=signup"><li class="list-item">S\'inscrire</li></a>
                            </ul>
                         </div>';
                } ?>

                <!-- search button for small media -->
                <div class="search" id="searcher">
                    <i class="fa fa-search fa-lg drop-link br-rd"></i>
                </div>
                
            </div>
        </div>	
    </div>
</div>