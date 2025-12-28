<?php
if(isset($_POST['id'])) {
/* show product */
	include_once '../App/init.php';
	$id = $_POST['id'];
	$prod_info = $product->selectProduct($id);
	$cat_name = $category->selectCategory($prod_info['prod_cat']);
	$admin = $admins->selectAdmin($prod_info['admin_id']);
    $admin_name = is_string($admin) ? 'pas encore' : $admin['admin_name'];
	include_once '../inc/panels/show-product.php';
    die();
}elseif (isset($_POST['filter'])) {
/* reorder table  */
    include_once '../App/init.php';
    $filter = filter_var($_POST['filter'], FILTER_SANITIZE_STRING);
    $order = filter_var($_POST['code'], FILTER_SANITIZE_STRING);
    $limit = PERPAGE;
    $condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$limit;
    $AllProduct = $product->selectProducts($condition);
    $order = $order === 'DESC' ? 'ASC' : 'DESC';
    $i = 1;
    include_once '../inc/tabels/product-table.php';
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
    $AllProduct = $product->selectProducts($condition);
    $i = $offset+1;
    include_once '../inc/tabels/product-table.php';
    die();
}elseif(isset($_POST['toDel']) && is_numeric($_POST['toDel'])){
/* delete product */
    include_once '../App/init.php';
    $id = $_POST['toDel'];
    $img = $_POST['pic'];
    $table = $_POST['pic'] == 'none' ? 'purchase_detail' : 'product';
    $id_col = $_POST['pic'] == 'none' ? 'detail_id' : 'prod_id';
    $result = $delete->removeElement($table, $id_col, $id, $img);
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
}elseif(isset($_POST['target']) && isset($_POST['column'])){
/* search product */
    include_once '../App/init.php';
    $target = filter_var($_POST['target'], FILTER_SANITIZE_STRING);
    $key = filter_var($_POST['column'], FILTER_SANITIZE_NUMBER_INT);
    $respons = $product->searchProduct($target, $key);
    if($respons['status'] == 1){
        $i = 1;
        $AllProduct = $respons['content'];
        include_once '../inc/tabels/product-table.php';
    }elseif($respons['status'] == 0){
        echo '<span class="err-msg">'.$respons['msg'].'</span>';
    }
    die();
}elseif(isset($_POST['name']) && isset($_FILES['prodpic'])) {
/* insert new product */
    include_once '../App/init.php';
	$product->setProductInfo($_POST['name'], 
                                $_POST['desc'], 
                                $_POST['buy-pric'], 
                                $_POST['sell-pric'],
                                $_POST['weight'],
                                $_POST['quanti'],
                                $_POST['alert'], 
                                $_POST['cat'],
                                $_POST['codebar'],
                                $_FILES['prodpic']);
    $detail = isset($_POST['detail']) ? $_POST['detail'] : 0;
    $respons = $product->addNewProduct($detail);
    echo json_encode($respons);
    die();
}elseif(isset($_POST['edit'])) {
/* show edit product form */
    include_once '../App/init.php';
    $id = $_POST['edit'];
    $prod_info = $product->selectProduct($id);
    include_once '../inc/forms/edit-product.php';
}elseif(isset($_POST['edit-name']) && is_string($_POST['edit-name'])){
/* save edit product changes */
    include_once '../App/init.php';
    $id = filter_var($_POST['prod_id'], FILTER_SANITIZE_NUMBER_INT);
    $product->setProductInfo($_POST['edit-name'], 
                                $_POST['desc'], 
                                $_POST['buy-pric'], 
                                $_POST['sell-pric'],
                                $_POST['weight'],
                                $_POST['quanti'], 
                                $_POST['alert'], 
                                $_POST['cat'],
                                $_POST['codebar'],
                                $_FILES['prodpic'],
                                $_POST['oldpic']);
    $respons = $product->editProductInfo($id);
    echo json_encode($respons);
    die();
}elseif(isset($_POST['product']) && is_numeric($_POST['product'])){
/* show discount panel */
    include_once '../App/init.php';
    $id = filter_var($_POST['product'], FILTER_SANITIZE_NUMBER_INT);
    $prod_info = $product->selectProduct($id);
    include_once '../inc/panels/discount-panel.php';
    die();
}elseif(isset($_POST['discount']) && isset($_POST['new-price']) && is_numeric($_POST['discount'])){
/* save discount changes */
    include_once '../App/init.php';
    $id = filter_var($_POST['discount'], FILTER_SANITIZE_NUMBER_INT);
    $price = filter_var($_POST['new-price'], FILTER_SANITIZE_NUMBER_INT);
    $respons = $product->discount($id, $price);
    echo json_encode($respons);
    die();
}elseif(isset($_POST['discont']) && is_numeric($_POST['discont'])){
/* remove discount on a product */
    include_once '../App/init.php';
    $id = filter_var($_POST['discont'], FILTER_SANITIZE_NUMBER_INT);
    $respons = $product->removeDiscount($id);
    echo json_encode($respons);
    die();
}elseif(isset($_POST['theDetail']) && is_numeric($_POST['theDetail'])){
/* add new product form for prod from purchase*/
    include_once '../App/init.php';
    $id = $_POST['theDetail'];
    $prodDetail = $purchase->selectTheDetail($id);
    $others = ' WHERE cat_level = 1';
    $fathers = $category->selectCategorys($others);
    include_once '../inc/forms/complete-product.php';
    die();
}else{
/* if some one try to hack */
    echo 'not today sweety';
    die();
}