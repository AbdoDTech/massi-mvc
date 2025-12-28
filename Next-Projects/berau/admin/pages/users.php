<?php

if(!isset($_GET['section'])){
	include_once 'pages/users/table.php';
}elseif(isset($_GET['section'])){
	$sect = $_GET['section'];
	include_once 'pages/users/'.$sect.'.php';
}

?>