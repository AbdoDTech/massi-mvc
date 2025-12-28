<?php
if(isset($_POST['target']) && isset($_POST['column'])){
/* search source */
    include_once '../App/init.php';
    $target = filter_var($_POST['target'], FILTER_SANITIZE_STRING);
    $key = filter_var($_POST['column'], FILTER_SANITIZE_NUMBER_INT);
    $respons = $resource->searchSources($target, $key);
    if($respons['status'] == 1){
        $i = 1;
        $AllSources = $respons['content'];
        include_once '../inc/tabels/sources-table.php';
    }elseif($respons['status'] == 0){
        echo '<span class="err-msg">'.$respons['msg'].'</span>';
    }
    die();
}elseif (isset($_POST['filter'])) {
/* reorder source table */
    include_once '../App/init.php';
    $filter = filter_var($_POST['filter'], FILTER_SANITIZE_STRING);
    $order = filter_var($_POST['code'], FILTER_SANITIZE_STRING);
    $limit = PERPAGE;
    $condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$limit;
    $AllSources = $resource->selectSources($condition);
    $order = $order === 'DESC' ? 'ASC' : 'DESC';
    $i = 1;
    include_once '../inc/tabels/sources-table.php';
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
    $AllSources = $resource->selectSources($condition);
    $i = $offset+1;
    include_once '../inc/tabels/sources-table.php';
    die();
}elseif(isset($_POST['toDel']) && is_numeric($_POST['toDel'])){
/* delete admin */
    include_once '../App/init.php';
    $id = $_POST['toDel'];
    $img = $_POST['pic'];
    $result = $delete->removeElement('sources', 'source_id', $id, $img);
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
}elseif(isset($_POST['new-source'])){
/* insert new source */
    include_once '../App/init.php';
    $resource->setsourceinfo($_POST['name'], $_POST['number'], $_POST['cat'], $_POST['brand']);
    $respons = $resource->addNewsource();
    echo json_encode($respons);
    die();
}elseif(isset($_POST['edit']) && is_numeric($_POST['edit'])){
/* show edit source panel */
	include_once '../App/init.php';
    $id = $_POST['edit'];
    $source = $resource->selectSource($id);
	$categorys = $category->selectCategorys();
    include_once '../inc/forms/edit-source.php';
}elseif(isset($_POST['edit-source']) && is_numeric($_POST['edit-source'])){
/* update source */
	include_once '../App/init.php';
    $resource->setsourceinfo($_POST['name'], $_POST['number'], $_POST['cat'], $_POST['brand']);
    $id = $_POST['edit-source'];
	$respons = $resource->editSource($id);
	echo json_encode($respons);
	die();
}else{
	echo 'not today baby';
	die();
}