<?php

if(!isset($_GET['section'])){
	include_once 'pages/client/table.php';
}elseif(isset($_GET['section'])){
	$sect = $_GET['section'];
	include_once 'pages/client/'.$sect.'.php';
}

?>