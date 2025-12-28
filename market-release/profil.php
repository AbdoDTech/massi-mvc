 <?php 
/* include html header and init file */
include_once 'inc/templates/header.php';
if(isset($_SESSION['user']) && $_SESSION['is_logged'] == TRUE){
	/* client_id */
	$id = $_SESSION['user']['id'];
	/* select user statistics */
	$dates = '2019-01-01';
	$sttstq = $profil->countOrders($id, $dates);
	/* select client info */
	$user = $client->selectClient($id);
	/* select last 3 orders */
	$order = $orders->orderHistory($id, $dates, '');
	/* select current order info */
    $current = $profil->currentOrder($id);

?>
    <body><!-- ***** Preloader Start ***** -->
    <div id="preloader">
        <div class="mosh-preloader"></div>
    </div>

    <!-- start landing section -->
    <header class="header-sec">
        <?php
        include_once 'inc/templates/uperbar.php';
        ?>
    </header>

    <section class="profil">
    	<div class="profil--sidebar">
    		<ul class="fixed-linkes br" id="fixed-side">
    			<li class="profil-content"><span class="data" data-id="index">Profil</span></li>
    			<li class="profil-content"><span class="data" data-id="info">Inforamation Personel</span></li>
    			<li class="profil-content"><span class="data" data-id="orders">Historique Des Commandes</span></li>
    			<li class="profil-content"><span class="data" data-id="wish-list">Wish List</span></li>
    			<li><a href="category">Aller Au Marché</a></li>
    			<li><a href="index?logout=yes">Se Déconnecter</a></li> 
    		</ul>
    	</div>
    	<div class="profil--content" id="profil-content">
    		<?php 
    			if(!isset($_GET['content']) || $_GET['content'] == 'home'){
    				include_once 'profil/index.php';
    			}elseif(isset($_GET['content']) && file_exists('profil/'.$_GET['content'].'.php') == 1){
    				$link = '';
    				include_once 'profil/'.$_GET['content'].'.php';
    			}
    		?>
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

}else{
	header('location: index');
	die();
}
?>