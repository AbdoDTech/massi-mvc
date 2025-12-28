<?php
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['new-add'])){
	
	include_once '../app/init.php';
	$cate->SetInfoCate($_POST['cat_name'], $_POST['role'], $_POST['parent']);
	$result = $cate->insertNewCat();
	if($result == 0){
		header('location: ../index.php?action=category&section=new-add&result=0');
		exit();
	}else{
		header('location: ../index.php?action=category&section=new-add&result=1');
	}

}else{
	header('location: ../index.php');
	exit();
}