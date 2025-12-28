<?php
if(isset($_POST['deshow']) && is_numeric($_POST['deshow'])){
/* finish pub duration */
	include_once '../App/init.php';
	$id = $_POST['deshow'];
	$respons = $partners->stopShow($id);
	echo json_encode($respons);
	die();
}elseif (isset($_POST['filter'])) {
/* reorder partners table */
    include_once '../App/init.php';
    $filter = filter_var($_POST['filter'], FILTER_SANITIZE_STRING);
    $order = filter_var($_POST['code'], FILTER_SANITIZE_STRING);
    $limit = PERPAGE;
    $condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$limit;
    $AllPartners = $partners->selectPartners($condition);
    $order = $order === 'DESC' ? 'ASC' : 'DESC';
    $i = 1;
    include_once '../inc/tabels/partners-table.php';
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
    $AllPartners = $partners->selectPartners($condition);
    $i = $offset+1;
    include_once '../inc/tabels/partners-table.php';
    die();
}elseif(isset($_POST['toDel']) && is_numeric($_POST['toDel'])){
/* delete admin */
    include_once '../App/init.php';
    $id = $_POST['toDel'];
    $img = $_POST['pic'];
    $result = $delete->removeElement('partners', 'partner_id', $id, $img);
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
}elseif(isset($_POST['new-partner'])){
/* insert new partner */
	include_once '../App/init.php';
	$partners->setPartnerInfo($_POST['name'], $_POST['desc'], $_POST['brand'], $_POST['level'], $_POST['duration'], $_FILES['logo']);
    $respons = $partners->addNewPartner();
    echo json_encode($respons);
    die();
}elseif(isset($_POST['target']) && isset($_POST['column'])){
/* search partner */
    include_once '../App/init.php';
    $target = filter_var($_POST['target'], FILTER_SANITIZE_STRING);
    $key = filter_var($_POST['column'], FILTER_SANITIZE_NUMBER_INT);
    $respons = $partners->searchPartner($target, $key);
    if($respons['status'] == 1){
        $i = 1;
        $AllPartners = $respons['content'];
        include_once '../inc/tabels/partners-table.php';
    }elseif($respons['status'] == 0){
        echo '<span class="err-msg">'.$respons['msg'].'</span>';
    }
    die();
}elseif(isset($_POST['edit'])) {
/* show edit partner form */
    include_once '../App/init.php';
    $id = $_POST['edit'];
    $info = $partners->selectPartner($id);
    include_once '../inc/forms/edit-partner.php';
}elseif(isset($_POST['edit-partner']) && is_numeric($_POST['edit-partner'])){
/* update partner info */
  include_once '../App/init.php';
  $id = filter_var($_POST['edit-partner'], FILTER_SANITIZE_NUMBER_INT);
  $partners->setPartnerInfo($_POST['name'], $_POST['desc'], $_POST['brand'], $_POST['level'], $_POST['duration'], $_FILES['logo'], $_POST['old-logo']);
  $respons = $partners->editPartnerInfo($id, $_POST['starting']);
  echo json_encode($respons);
  die();
}else{
	echo 'try later honey';
}