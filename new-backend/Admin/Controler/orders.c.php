<?php
if(isset($_POST['id'])) {
/* show order-info panel */
	include_once '../App/init.php';
	$id = $_POST['id'];
	$order_info = $orders->selectOrder($id);
	$order_detaile = $orders->selectOrderProducts($id);
	$cliente = $client->selectClient($order_info['client_id']);
	$d_date = $order_info['delivred_date'] === '0000-00-00 00:00:00' ? 'Pas Livré' : $order_info['delivred_date'];
	include_once '../inc/panels/show-order.php';
	die();
}elseif (isset($_POST['filter'])) {
/* reorder orders table */
	include_once '../App/init.php';
	$filter = filter_var($_POST['filter'], FILTER_SANITIZE_STRING);
	$order = filter_var($_POST['code'], FILTER_SANITIZE_STRING);
	$limit = PERPAGE;
    $condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$limit;
	$AllOrders = $orders->selectOrders($condition);
	$order = $order === 'DESC' ? 'ASC' : 'DESC';
	$i = 1;
	include_once '../inc/tabels/orders-table.php';
	die();
}elseif(isset($_POST['pagginat'])){
/* pagination system */
    include_once '../App/init.php';
    $page = $_POST['pagginat'];
    $filter = $_POST['title'];
    $order = $_POST['order'];
    $limit = PERPAGE;
    $offset = ($page - 1) * $limit;
    $condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$offset.', '.$limit;
    $AllOrders = $orders->selectOrders($condition);
    $i = $offset+1;
    include_once '../inc/tabels/orders-table.php';
    die();
}elseif(isset($_POST['toDel']) && is_numeric($_POST['toDel'])){
/* delete order */
    include_once '../App/init.php';
    $id = $_POST['toDel'];
    $img = $_POST['pic'];
    $respons = $delete->removeElement('order_detaile', 'order_id', $id, $img);
    $result = $delete->removeElement('orders', 'order_id', $id, $img);
    if($result == TRUE && $respons == TRUE){
        echo '<div class="scc-msg">
                <span class="close">OK L\'élément a ete suprimer</span>
                <span></span>
              </div>';
    }else{
        echo '<div class="err-msg">
                <span class="close">Dsl l\'opération a ete échoué, réessayer plus tard</span>
                <span></span>
              </div>';
    }
    die();
}elseif(isset($_POST['reaction'])) {
/* react to the order {refuse or accept} */
	include_once '../App/init.php';
	$action = filter_var($_POST['reaction'], FILTER_SANITIZE_STRING);
	$id = filter_var($_POST['order'], FILTER_SANITIZE_NUMBER_INT);
	$admin = $_SESSION['admin']['id'];
	$respons = $orders->dealWithNewOrder($id, $action, $admin);
	echo json_encode($respons);
	die();
}elseif(isset($_POST['target']) && isset($_POST['column'])){
/* search order in orders table */
    include_once '../App/init.php';
    $target = filter_var($_POST['target'], FILTER_SANITIZE_STRING);
    $key = filter_var($_POST['column'], FILTER_SANITIZE_NUMBER_INT);
    $AllOrders = $orders->searchOrder($target, $key);
	$order = 'DESC';
    $i = 1;
    if($AllOrders['status'] == 0){
    	echo $AllOrders['msg'];
    }else{
    	$AllOrders = $AllOrders['content'];
    	include_once '../inc/tabels/orders-table.php';
    }
    die();
}elseif(isset($_POST['dateFilter']) && is_numeric($_POST['dateFilter'])){
/* filter statistique by date */
	include_once '../App/init.php';
	$days = filter_var($_POST['dateFilter'], FILTER_SANITIZE_NUMBER_INT);
	$second = time() - ($days * 86400);
	$date = $days == 0 ? '01-01-2020' : date('Y-m-d', $second);
	$statique = $orders->getStatistique($date);
	?>
	<div class="stq-panel first-stq dark-shad">
        <p>Command<i class="fa fa-shopping-cart fa-2x"></i></p>
        <span><?php echo $statique['all']; ?> Command</span>
    </div>
    <div class="stq-panel second-stq dark-shad">
        <p>Livrer<i class="fa fa-truck fa-2x"></i></p>
        <span><?php echo $statique['delivred']; ?> Command</span>
    </div>
    <div class="stq-panel therd-stq dark-shad">
        <p>En Attente<i class="fa fa-pause fa-2x"></i></p>
        <span><?php echo $statique['waiting']; ?> Command</span>
    </div>
    <div class="stq-panel forth-stq dark-shad">
        <p>Total Revenu<i class="fa fa-credit-card fa-2x"></i></p>
        <span><?php echo $statique['revenu']; ?>.00DA</span>
    </div>
	<?php
}else {
	echo 'Not today sweety';
}