<?php
if(isset($_POST['panel'])){
    include_once '../App/init.php';
	$panel = $_POST['panel'];
	include_once '../inc/forms/new-'.$panel.'.php';
	die();
}elseif(isset($_POST['getOrder']) && is_numeric($_POST['getOrder'])){
    include_once '../App/init.php';
    $limit = $_POST['getOrder'];
    $id = $_POST['exist'];
    $ids = implode("', '", $id);
    /* get online new orders express */
    $condition = " WHERE order_id NOT IN ('$ids') AND order_type = 'Express' AND status = 'Nouveau' ORDER BY order_date ASC LIMIT ".$limit;
    $express = $orders->selectOrdersCostum($condition);
    $respons['express'] = "";
    foreach ($express as $exp) {
        $respons['express'] .= '<li class="new-order order-ex see-info" data-id="'.$exp['id'].'" data-name="orders">
                                    <span><i class="fa fa-'.$exp['status'].' fa-md"></i>'.$exp['email'].'</span>
                                    <span class="rgt">il\'y a '.$exp['time'].'</span>
                                    <span>'.$exp['type'].'</span>
                                    <span class="rgt">'.$exp['price'].'</span>
                                </li>';
    }
    $respons['status'] = 1;
    /* start standrd orders */
    if(sizeof($express) < $limit){
        $newlimit = $limit - sizeof($express);
        $condition = " WHERE order_id NOT IN ('$ids') AND order_type = 'Standard' AND status = 'Nouveau' ORDER BY order_date ASC LIMIT ".$newlimit;
        $standard = $orders->selectOrdersCostum($condition);
        $respons['standard'] = "";
        foreach ($standard as $std) {
            $respons['standard'] .= '<li class="new-order order-ex see-info" data-id="'.$std['id'].'" data-name="orders">
                                        <span><i class="fa fa-'.$std['status'].' fa-md"></i>'.$std['email'].'</span>
                                        <span class="rgt">il\'y a '.$std['time'].'</span>
                                        <span>'.$std['type'].'</span>
                                        <span class="rgt">'.$std['price'].'</span>
                                    </li>';
        }
        $respons['status'] = 2;
    }
    echo json_encode($respons);
    die();

}elseif(isset($_POST['dateFilter']) && is_numeric($_POST['dateFilter'])){
	include_once '../App/init.php';
	$days = filter_var($_POST['dateFilter'], FILTER_SANITIZE_NUMBER_INT);
	$second = time() - ($days * 86400);
	$date = $days == 0 ? '01-01-2020' : date('Y-m-d', $second);
	$clientStq = $client->getStatistique($date);
	$orderStq = $orders->getStatistique($date);
	$productStq = $product->getStatistique();
	$messageStq = $messages->getStatistique($date);
	?>
	<div class="stq-panel first-stq dark-shad">
        <p>Visiteur<i class="fa fa-users fa-2x"></i></p>
        <span><?php echo $clientStq['visiturs'];?> Visiteur</span>
        <span><?php echo $clientStq['all'];?> Inscrit</span>
        <span><?php echo $clientStq['active'];?> Actif</span>
    </div>
    <div class="stq-panel second-stq dark-shad">
        <p>Commande<i class="fa fa-shopping-cart fa-2x"></i></p>
        <span><?php echo $orderStq['all'];?> Commande</span>
        <span><?php echo $orderStq['delivred'];?> livré</span>
        <span><?php echo $orderStq['waiting'];?> En attente</span>
    </div>
    <div class="stq-panel therd-stq dark-shad">
        <p>Produit<i class="fa fa-tags fa-2x"></i></p>
        <span><?php echo $productStq['all'];?> Produit</span>
        <span><?php echo $productStq['fully'];?> Disponible</span>
        <span><?php echo $productStq['empty'];?> Indisponible</span>
    </div>
    <div class="stq-panel forth-stq dark-shad">
        <p>Message<i class="fa fa-envelope fa-2x"></i></p>
        <span><?php echo $messageStq['all'];?> Message</span>
        <span><?php echo $messageStq['new'];?> Nouveau</span>
        <span><?php echo $messageStq['review'];?> Commantaire</span>
    </div>
	<?php
	die();
}else{
	echo 'not today bb';
	die();
}