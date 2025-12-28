<?php

if(!isset($_GET['section'])){
	include_once 'pages/category/table.php';
}elseif(isset($_GET['section'])){
	$sect = $_GET['section'];
	include_once 'pages/category/'.$sect.'.php';
}

?>