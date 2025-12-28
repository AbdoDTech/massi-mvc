<?php 
/* include html header and init file */
include_once 'inc/templates/header.php';

$json = file_get_contents('products.json');
$prods = json_decode($json, true);

$id = 131;
foreach($prods as $prod){
    $name = filter_var($prod['name'], FILTER_SANITIZE_STRING);
    $desc = filter_var($prod['description'], FILTER_SANITIZE_STRING);
    $newName = $name . ' ' . $desc;
    $data = "`description_fr` = '$newName'";

    $proda = $product->updateName($data, $id);
    echo $proda;
    $id++;
}