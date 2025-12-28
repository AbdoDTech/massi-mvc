<?php
if(isset($_POST['id']) && is_numeric($_POST['id'])){
/* show purchase-info panel */
    include_once '../App/init.php';
    $id = $_POST['id'];
    $purch = $purchase->selectPurchase($id);
    include_once '../inc/panels/show-purchase.php';
    die();
}elseif(isset($_POST['filter']) && isset($_POST['code'])){
/* reorder purchase table */
    include_once '../App/init.php';
    $filter = filter_var($_POST['filter'], FILTER_SANITIZE_STRING);
    $order = filter_var($_POST['code'], FILTER_SANITIZE_STRING);
    $limit = PERPAGE;
    $condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$limit;
    $Allpurchase = $purchase->selectPurchases($condition);
    $order = $order === 'DESC' ? 'ASC' : 'DESC';
    $i = 1;
    include_once '../inc/tabels/purchase-table.php';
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
    $Allpurchase = $purchase->selectPurchases($condition);
    $i = $offset+1;
    include_once '../inc/tabels/purchase-table.php';
    die();
}elseif(isset($_POST['toDel']) && is_numeric($_POST['toDel'])){
/* delete purchase */
    include_once '../App/init.php';
    $id = $_POST['toDel'];
    $img = $_POST['pic'];
    $respons = $delete->removeElement('purchase_detail', 'purchase_id', $id, $img);
    $result = $delete->removeElement('purchase', 'purchase_id', $id, $img);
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
}elseif(isset($_POST['target']) && isset($_POST['column'])){
/* search purchase */
    include_once '../App/init.php';
    $target = filter_var($_POST['target'], FILTER_SANITIZE_STRING);
    $key = filter_var($_POST['column'], FILTER_SANITIZE_NUMBER_INT);
    $Allpurchase = $purchase->searchPurchase($target, $key);
    $order = $order == 'DESC' ? 'ASC' : 'DESC';
    $i = 1;
    include_once '../inc/tabels/purchase-table.php';
    die();
}elseif(isset($_POST['prodsIn']) && is_numeric($_POST['prodsIn'])){
/*  */
    $num = filter_var($_POST['prodsIn'], FILTER_SANITIZE_NUMBER_INT);
    include_once '../inc/forms/purchase-product-side.php';
    die();
}elseif(isset($_POST['new-purchase'])){
/* insert new purchase */
    include_once '../App/init.php';
    $source = empty($_POST['name']) ? $_POST['old'] : $_POST['name'];
    $sourceType = empty($_POST['name']) ? 'old': 'new';
    $paid = $_POST['paid'];
    $prodsNum = $_POST['prod-num'];
    $prods = array();
    for ($i=0; $i < $prodsNum; $i++) { 
        $group['code'] = $_POST['code-'.$i];
        $group['qnt'] = $_POST['qnt-'.$i];
        $group['buy'] = $_POST['buy-'.$i];
        $group['sell'] = $_POST['sell-'.$i];
        array_push($prods, $group);
    }
    $purchase->setpurchaseinfo($source, $paid, $prodsNum, $prods, $sourceType);
    $respons = $purchase->newPurchase();
    echo json_encode($respons);
}elseif(isset($_POST['dateFilter']) && is_numeric($_POST['dateFilter'])){
/* filter statistique by date */
    include_once '../App/init.php';
    $days = filter_var($_POST['dateFilter'], FILTER_SANITIZE_NUMBER_INT);
    $second = time() - ($days * 86400);
    $date = $days == 0 ? '01-01-2020' : date('Y-m-d', $second);
    $statique = $purchase->getStatistique($date);
    ?>
    <div class="stq-panel first-stq dark-shad">
        <p>Valeur Des Achats<i class="fa fa-shopping-cart fa-2x"></i></p>
        <span><?php echo $statique['all']; ?>.00DA</span>
    </div>
    <div class="stq-panel second-stq dark-shad">
        <p>Montant Payé<i class="fa fa-truck fa-2x"></i></p>
        <span><?php echo $statique['payed']; ?>.00DA</span>
    </div>
    <div class="stq-panel therd-stq dark-shad">
        <p>Montant Des Dettes<i class="fa fa-pause fa-2x"></i></p>
        <span><?php echo $statique['debts']; ?>.00DA</span>
    </div>
    <div class="stq-panel forth-stq dark-shad">
        <p>Produit Achte<i class="fa fa-credit-card fa-2x"></i></p>
        <span><?php echo $statique['prods']; ?> Produit</span>
    </div>
    <?php
    die();
}elseif(isset($_POST['purchaseDetail']) && is_numeric($_POST['purchaseDetail'])){
/* show purchase detail */
    include_once '../App/init.php';
    $id = $_POST['purchaseDetail'];
    $respons = $purchase->getPurechaseDetail($id);
    include_once '../inc/panels/show-purchase-detail.php';
    die();
}else{
    echo 'not today baby';
}