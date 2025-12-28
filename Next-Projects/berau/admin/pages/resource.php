<?php

if(!isset($_GET['section'])){
	include_once 'pages/resource/table.php';
}elseif(isset($_GET['section'])){
	$secti = $_GET['section'];
	include_once 'pages/resource/'.$secti.'.php';
}else{
	header('location: index.php');
}

?>