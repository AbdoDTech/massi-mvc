<div class="uper-bar-holder">
    <div class="uper-bar" id="uper-bar">
    	<!-- search engine -->
    	<form class="search-box" method="post" action="searche.php">
    		<input type="search" name="search" class="writing" placeholder="rechercher un produit...">
    		<button name="submit" value="" class="sending btn btn--green"><i class="fa fa-search fa-lg"></i></button>
    	</form>
    
    	<!-- Company Logo -->
    	<div class="logo-box">
    		<a href="index.php"><span><img src="Admin/uplaod/layout/<?php echo $TageLine['site_logo'];?>"></span></a>
    	</div>
    
    	<!-- login button -->
    	<div class="c-info-box">
    		<!--<div class="wishes side-not" data-type="Enregistre" data-user="<?php echo $client_id; ?>">
    			<i class="fa fa-heart fa-lg"></i>
    			<span class="noti" id="save-noti">0</span>
    			<ul class="not-content larg br br-rd"></ul>
    		</div>-->
    		<div class="order side-not drop-link" data-type="Command" data-user="<?php echo $client_id; ?>"> 
    			<i class="fa fa-cart-plus fa-2x show-panel"></i>
    			<span class="noti" id="ord-noti">0</span>
    			<ul class="not-content larg drop-down br br-rd"></ul> 
    		</div>
    		<?php if(isset($_SESSION['user']) && $_SESSION['is_logged'] == TRUE){
    			echo '<div class="client info-drop drop-link" data-type="user-panel" data-user="'.$client_id.'">
    					<i class="fa fa-user fa-2x"></i>
    					<ul class="user-links drop-down br br-rd">
                            <a href="profil.php"><li class="user-link">Profil</li></a>
                            <a href="profil.php?content=orders"><li class="user-link">Command</li></a>
                            <a href="profil.php?content=wish-list"><li class="user-link">Wish List</li></a>
                            <a href="profil.php?content=info"><li class="user-link">Mes Information</li></a>
                            <a href="payment.php"><li class="user-link">Paiement</li></a>
                            <a href="category.php"><li class="user-link">Catégorie</li></a>
                            <a href="index.php?logout=yes"><li class="user-link">Déconnexion</li></a>
                        </ul>
    				 </div>';
    		}elseif(!isset($_SESSION['user'])){
    		    echo '<div class="client info-drop drop-link" data-type="user-panel" data-user="'.$client_id.'">
    					<i class="fa fa-user fa-2x"></i>
    					<ul class="user-links drop-down br br-rd">
                            <a href="login.php?form=login"><li class="user-link">Connecter</li></a>
                            <a href="login.php?form=register"><li class="user-link">S\'inscrire</li></a>
                        </ul>
    				 </div>';
    		} ?>
    	</div>
    </div>
</div>