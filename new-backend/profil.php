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
    <body>

    <!-- start landing section -->
    <header class="header-sec">
        <?php
        include_once 'inc/templates/uperbar.php';
        ?>
    </header>

    <section class="profil fx sb container">
        <!-- profil sidebar -->
    	<div class="profil-sidebar br-3 br-rd">
            <div class="sidebar-head fx">
                <div class="user-img img-circle">
                    <img src="upload/client.jpg" alt="" class="res-img">
                </div>
                <div class="user-desc">
                    <h4 class="user-name"><?=$user['fname'].' '.$user['lname']; ?></h4>
                    <p class="user-phone">0<?=$user['phone_num']; ?></p>
                </div>
            </div>
    		<ul class="side-links" id="fixed-side">
    			<li class="side-link profil-content"><i class="fa fa-home"></i><span class="data" data-id="index">Profil</span></li>
    			<li class="side-link profil-content"><i class="fa fa-cart-plus"></i><span class="data" data-id="orders">Commandes</span></li>
    			<li class="side-link profil-content"><i class="fa fa-heart"></i><span class="data" data-id="wish-list">Wish List</span></li>
                <li class="side-link profil-content"><i class="fa fa-gear"></i><span class="data" data-id="info">Parametre</span></li>
    			<li class="side-link "><i class="fa fa-sign-out"></i><a href="index.php?logout=yes">Déconnecter</a></li>
    		</ul>
    	</div>
        <!-- profil content side -->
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
    
<?php
/******* include the footer *******/
	include_once 'inc/templates/footer.php';

}else{
	header('location: index.php');
	die();
}
?>