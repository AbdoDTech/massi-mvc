<?php
if(isset($_POST['id'])) {
/* show admin info panel */
	include_once '../App/init.php';
	$id = $_POST['id'];
	$admin_info = $admins->selectAdmin($id);
	include_once '../inc/panels/show-admin.php';
    die();
}elseif (isset($_POST['filter'])) {
/* reorder admins table */
	include_once '../App/init.php';
	$filter = filter_var($_POST['filter'], FILTER_SANITIZE_STRING);
	$order = filter_var($_POST['code'], FILTER_SANITIZE_STRING);
	$limit = PERPAGE;
    $condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$limit;
	$Alladmins = $admins->selectAdmins($condition);
	$order = $order == 'DESC' ? 'ASC' : 'DESC';
	$i = 1;
	include_once '../inc/tabels/admin-table.php';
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
    $Alladmins = $admins->selectAdmins($condition);
    $i = $offset+1;
    include_once '../inc/tabels/admin-table.php';
    die();
}elseif(isset($_POST['toDel']) && is_numeric($_POST['toDel'])){
/* delete admin */
    include_once '../App/init.php';
    $id = $_POST['toDel'];
    $img = $_POST['pic'];
    $result = $delete->removeElement('admins', 'admin_id', $id, $img);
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
}elseif (isset($_POST['new-admin']) && $_POST['new-admin'] === 'add-admin'){
/* insert naw admin */
    include_once '../App/init.php';
    $admins->setAdminInfo($_POST['name'], $_POST['fullname'], $_POST['email'], $_POST['password'], $_POST['role']);
    $respons = $admins->addNewAdmin();
    echo json_encode($respons);
    die();
}elseif(isset($_POST['admin']) && isset($_POST['role']) && is_numeric($_POST['admin']) && is_string($_POST['role'])){
/* update admin role */
	include_once '../App/init.php';
	$id = filter_var($_POST['admin'], FILTER_SANITIZE_NUMBER_INT);
	$role = filter_var($_POST['role'], FILTER_SANITIZE_STRING);
	$respons = $admins->updateAdminRole($id, $role);
	echo json_encode($respons);
    die();
}elseif(isset($_POST['target']) && isset($_POST['column'])){
/* search for admins */
    include_once '../App/init.php';
    $target = filter_var($_POST['target'], FILTER_SANITIZE_STRING);
    $key = filter_var($_POST['column'], FILTER_SANITIZE_NUMBER_INT);
    $Alladmins = $admins->searchadmin($target, $key);
	$order = 'DESC';
    $i = 1;
    if($Alladmins['status'] == 0){
    	echo $Alladmins['msg'];
    }else{
    	$Alladmins = $Alladmins['content'];
    	include_once '../inc/tabels/admin-table.php';
    }
    die();
}else{
/* if somone try to hack */
	echo 'fuck you bitch dont try this again';
}