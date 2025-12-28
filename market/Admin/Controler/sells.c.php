<?php
if(isset($_POST['id'])) {
/* show sell-info panel */
	include_once '../App/init.php';
	$id = $_POST['id'];
	$sell_info = $sells->selectSell($id);
	$sell_detaile = $sells->selectSellProducts($id);
	include_once '../inc/panels/show-sell.php';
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
    $AllSells = $sells->selectSells($condition);
    $i = $offset+1;
    include_once '../inc/tabels/sells-table.php';
    die();
}elseif(isset($_POST['toDel']) && is_numeric($_POST['toDel'])){
/* delete sell */
    include_once '../App/init.php';
    $id = $_POST['toDel'];
    $img = $_POST['pic'];
    $respons = $delete->removeElement('sell_detail', 'sell_id', $id, $img);
    $result = $delete->removeElement('sells', 'sell_id', $id, $img);
    if($result == TRUE && $respons == TRUE){
        echo '<div class="scc-msg">
                <span class="close">OK L\'élément a ete suprimer</span>
              </div>';
    }else{
        echo '<div class="err-msg">
                <span class="close">Dsl l\'opération a ete échoué, réessayer plus tard</span>
              </div>';
    }
    die();
}elseif(isset($_POST['code']) && isset($_POST['qnt'])){
    include_once '../App/init.php';
    $prod = $product->selectProductByBarcode($_POST['code']);
    if($prod != 0){
    	$qnt = $_POST['qnt'];
	    $price = $qnt * $prod['prod_sell'];
	    $result['prod'] = '<div class="slctd-prod">
	                    <span>'.$prod['prod_name'].' '.$prod['prod_desc'].'</span>
	                    <input type="hidden" name="id-'.$_POST['counter'].'" value="'.$prod['prod_id'].'">
	                    <input type="number" name="qnt-'.$_POST['counter'].'" value="'.$qnt.'" class="prod-qnt">
	                    <input type="text" value="'.$price.'.00DA" readonly data-price="'.$price.'" data-unit="'.$prod['prod_sell'].'" class="prod-prix">
	                </div>';
	    $result['price'] = $price;
	    $result['status'] = 1;
    }else{
    	$result['status'] = 0;
    	$result['content'] = '<span class="fly-err">Ce Produit n\'exist pas</span>';
    }
    echo json_encode($result);
    die();
}elseif(isset($_POST['new-sell'])){
/* new sell */
	include_once '../App/init.php';
	$count = $_POST['counter'];
	$prods = array();
	for ($i=0; $i < $count; $i++) { 
		if($_POST['qnt-'.$i] > 0){
			$info['id'] = $_POST['id-'.$i];
			$info['qnt'] = $_POST['qnt-'.$i];
			array_push($prods, $info);
		}
	}
	$sells->setSellInfo($prods);
	$respons = $sells->addNewSell();
    $respons['print'] = 1;
	echo json_encode($respons);
	die();
}elseif (isset($_POST['filter'])) {
/* reorder sells table */
	include_once '../App/init.php';
	$filter = filter_var($_POST['filter'], FILTER_SANITIZE_STRING);
	$order = filter_var($_POST['code'], FILTER_SANITIZE_STRING);
	$limit = PERPAGE;
    $condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$limit;
	$AllSells = $sells->selectSells($condition);
	$order = $order === 'DESC' ? 'ASC' : 'DESC';
	$i = 1;
	include_once '../inc/tabels/sells-table.php';
	die();
}elseif(isset($_POST['target']) && isset($_POST['column'])){
/* search sell in sells table */
    include_once '../App/init.php';
    $target = filter_var($_POST['target'], FILTER_SANITIZE_STRING);
    $key = filter_var($_POST['column'], FILTER_SANITIZE_NUMBER_INT);
    $AllSells = $sells->searchSell($target, $key);
	$order = 'DESC';
    $i = 1;
    if($AllSells['status'] == 0){
    	echo $AllSells['msg'];
    }else{
    	$AllSells = $AllSells['content'];
    	include_once '../inc/tabels/sells-table.php';
    }
    die();
}elseif(isset($_POST['dateFilter']) && is_numeric($_POST['dateFilter'])){
/* filter statistique by date */
	include_once '../App/init.php';
	$days = filter_var($_POST['dateFilter'], FILTER_SANITIZE_NUMBER_INT);
	$second = time() - ($days * 86400);
	$date = $days == 0 ? '01-01-2020' : date('Y-m-d', $second);
	$statique = $sells->getStatistique($date);
	?>
	<div class="stq-panel first-stq dark-shad">
            <p>Command<i class="fa fa-shopping-cart fa-2x"></i></p>
            <span><?php echo $statique['all']; ?> Command</span>
        </div>
        <div class="stq-panel second-stq dark-shad">
            <p>Livrer<i class="fa fa-tags fa-2x"></i></p>
            <span><?php echo $statique['prods']; ?> Produit</span>
        </div>
        <div class="stq-panel therd-stq dark-shad">
            <p>Total Revenu<i class="fa fa-money fa-2x"></i></p>
            <span><?php echo $statique['revenu']; ?>.00DA</span>
        </div>
	<?php
}else{
	echo 'try later honey';
}