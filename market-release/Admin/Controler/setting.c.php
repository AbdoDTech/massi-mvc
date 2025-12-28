<?php
if(isset($_POST['prsnl-info'])){
	include_once '../App/init.php';
	$id = $_SESSION['admin']['id'];
	$admins->setAdminInfo($_POST['user'], $_POST['name'], $_POST['email'], $_POST['password'], $_POST['role']);
	$result = $admins->editPersonelInfo($id);
	echo json_encode($result);
	die();
}elseif(isset($_POST['prsnl-pswd'])){
	include_once '../App/init.php';
	$id = $_SESSION['admin']['id'];
	$result = $admins->editPassword($_POST['pass-1'], $_POST['pass-2'], $_POST['pass-o'], $id);
	echo json_encode($result);
	die();
}elseif(isset($_POST['edit-layout'])){
	include_once '../App/init.php';
	$layout->setLayoutInfo($_POST['name'], $_POST['title'], $_POST['desc'], $_FILES['logo'], $_POST['old-logo'], $_POST['password']);
	$result = $layout->editLayout();
	echo json_encode($result);
	die();
}else{
	echo 'no honey';
}