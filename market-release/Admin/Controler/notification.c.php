<?php
if(isset($_POST['type']) && is_string($_POST['type'])){
	include_once '../App/init.php';
	include_once '../inc/panels/not-'.$_POST['type'].'.php';
	die();
}elseif(isset($_POST['getNot']) && $_POST['getNot'] == 'message'){
	/* count new messages */
	include_once '../App/init.php';
	$condition = " WHERE seen = 0";
	$count_new_msg = $messages->selectMessages($condition);
	$count = sizeof($count_new_msg);
	echo json_encode($count);
	die();
}else{
	echo 'happy day';
}