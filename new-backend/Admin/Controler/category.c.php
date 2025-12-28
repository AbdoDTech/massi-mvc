<?php

if(isset($_POST['id'])) {
/* show cat info panel */
	include_once '../App/init.php';
	$id = $_POST['id'];
	$category_info = $category->selectCategory($id);
	include_once '../inc/panels/show-category.php';
    die();
}elseif (isset($_POST['filter'])) {
/* reorder cats table */
	include_once '../App/init.php';
	$filter = $_POST['filter'];
	$order = $_POST['code'];
    $limit = PERPAGE;
    $condition = " ORDER BY ".$filter." ".$order." LIMIT ".$limit;
	$AllCats = $category->selectCategorys($condition);
    $order = $order === 'DESC' ? 'ASC' : 'DESC';
    $i = 1;
	include_once '../inc/tabels/category-table.php';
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
    $AllCats = $category->selectCategorys($condition);
    $i = $offset+1;
    include_once '../inc/tabels/category-table.php';
    die();
}elseif(isset($_POST['toDel']) && is_numeric($_POST['toDel'])){
/* delete product */
    include_once '../App/init.php';
    $id = $_POST['toDel'];
    $img = $_POST['pic'];
    $result = $delete->removeElement('category', 'cat_id', $id, $img);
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
}elseif (isset($_POST['new-cat']) && $_POST['new-cat'] == 'new') {
/* insert new cat */
    include_once '../App/init.php';
    $category->setCategoryInfo(
    	$_POST['cat_name'], 
    	$_POST['desc'],
        $_FILES['catpic'], 
    	$_POST['level'], 
    	$_POST['father'], 
    	$_POST['admin']
    );
    $respons = $category->addNewCat();
    echo json_encode($respons);
    die();
}elseif(isset($_POST['target']) && isset($_POST['column'])){
/* search for cats */
    include_once '../App/init.php';
    $target = filter_var($_POST['target'], FILTER_SANITIZE_STRING);
    $key = filter_var($_POST['column'], FILTER_SANITIZE_NUMBER_INT);
    $respons = $category->searchcategory($target, $key);
    if($respons['status'] == 1){
        $i = 1;
        $AllCats = $respons['content'];
        include_once '../inc/tabels/category-table.php';
    }elseif($respons['status'] == 0){
        echo '<span class="err-msg">'.$respons['msg'].'</span>';
    }
    die();
}elseif(isset($_POST['edit'])) {
/* show edit cat panel */
	include_once '../App/init.php';
	$id = $_POST['edit'];
	$category_info = $category->selectCategory($id);
	include_once '../inc/forms/edit-category.php';
    die();
}elseif(isset($_POST['edit-cat']) && is_numeric($_POST['edit-cat'])){
/* update cat info */
	include_once '../App/init.php';
    $id = filter_var($_POST['edit-cat'], FILTER_SANITIZE_NUMBER_INT);
    $category->setCategoryInfo(
    	$_POST['cat_name'], 
        $_POST['cat_desc'],
        $_FILES['catpic'], 
        $_POST['level'], 
        $_POST['father'], 
        $_POST['admin'],
        $_POST['oldpic']
    );
    $respons = $category->editCategory($id);
    echo json_encode($respons);
    die();
}else{
    echo 'not today my lady';
    die();
}