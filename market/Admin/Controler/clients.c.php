<?php
if(isset($_POST['id'])) {
/* show client info panel */
	include_once '../App/init.php';
	$id = $_POST['id'];
	$client_info = $client->selectClient($id);
	include_once '../inc/panels/show-client.php';
	die();
}elseif (isset($_POST['filter'])) {
/* reorder clients table*/
	include_once '../App/init.php';
	$filter = filter_var($_POST['filter'], FILTER_SANITIZE_STRING);
	$order = filter_var($_POST['code'], FILTER_SANITIZE_STRING);
	$limit = PERPAGE;
    $condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$limit;
	$AllClients = $client->selectClients($condition);
	$order = $order === 'DESC' ? 'ASC' : 'DESC';
	$i = 1;
	include_once '../inc/tabels/client-table.php';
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
    $AllClients = $client->selectClients($condition);
    $i = $offset+1;
    include_once '../inc/tabels/client-table.php';
    die();
}elseif(isset($_POST['toDel']) && is_numeric($_POST['toDel'])){
/* delete client */
    include_once '../App/init.php';
    $id = $_POST['toDel'];
    $img = $_POST['pic'];
    $result = $delete->removeElement('users', 'user_id', $id, $img);
    if($result == TRUE){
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
}elseif (isset($_POST['new-client']) && $_POST['new-client'] == 'add-client') {
/* insert new client */
    include_once '../App/init.php';
    $client->setClientInfo($_POST['email'], $_POST['pass'], $_POST['number'], $_POST['fname'], $_POST['lname'], $_POST['birth'], $_POST['adress']);
    $respons = $client->addNewClient();
    echo json_encode($respons);
    die();
}elseif(isset($_POST['client']) && is_numeric($_POST['client'])){
/* show client orders panel */
	include_once '../App/init.php';
	$id = filter_var($_POST['client'], FILTER_SANITIZE_NUMBER_INT);
	$condition = "WHERE client_id = '$id' ORDER BY order_date DESC LIMIT 10";
	$client_order = $orders->selectOrders($condition);
	include_once '../inc/panels/show-client-orders.php';
	die();
}elseif(isset($_POST['target']) && isset($_POST['column'])){
/* find a client in the clients table */
    include_once '../App/init.php';
    $target = filter_var($_POST['target'], FILTER_SANITIZE_STRING);
    $key = filter_var($_POST['column'], FILTER_SANITIZE_NUMBER_INT);
    $AllClients = $client->searchclient($target, $key);
	$order = 'DESC';
    $i = 1;
    if($AllClients['status'] == 0){
    	echo $AllClients['msg'];
    }else{
    	$AllClients = $AllClients['content'];
    	include_once '../inc/tabels/client-table.php';
    }
    die();
}elseif(isset($_POST['dateFilter']) && is_numeric($_POST['dateFilter'])){
/* filter statistique by date */
	include_once '../App/init.php';
	$days = filter_var($_POST['dateFilter'], FILTER_SANITIZE_NUMBER_INT);
	$second = time() - ($days * 86400);
	$date = $days == 0 ? '01-01-2020' : date('Y-m-d', $second);
	$statique = $client->getStatistique($date);
	?>
	<div class="stq-panel first-stq dark-shad">
        <p>Total visiteurs<i class="fa fa-user fa-2x"></i></p>
        <span><?php echo $statique['visiturs']; ?> visiteur</span>
    </div>
    <div class="stq-panel second-stq dark-shad">
        <p>Tout Les Client<i class="fa fa-credit-card fa-2x"></i></p>
        <span><?php echo $statique['all']; ?> Client</span>
    </div>
    <div class="stq-panel therd-stq dark-shad">
        <p>Client Active<i class="fa fa-desktop fa-2x"></i></p>
        <span><?php echo $statique['active']; ?> Client</span>
    </div>
    <div class="stq-panel forth-stq dark-shad">
        <p>Non Active<i class="fa fa-truck fa-2x"></i></p>
        <span><?php echo $statique['sleep']; ?> Client</span>
    </div>
	<?php
}else{
	echo 'not today sweety';
}