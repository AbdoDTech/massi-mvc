<?php

 //databass conection
	session_start();

	ini_set('display_errors', 'On');

	error_reporting(E_ALL);

	include 'connect.php';

	$sessionuser = '';

	if(isset($_SESSION['User_Name'])) {
		$sessionuser = $_SESSION['User_Name'];
	}

 // Routes

 	$tpl  = 'includes/templates/';
 	$lng = 'includes/langueges/';
 	$lab  = 'includes/laiberiers/';
 	$func = 'includes/functions/';
 	$lmg  = 'layout/images/';
 	$css  = 'layout/css/';
 	$js   = 'layout/js/';

 // importante fills

 	include $func . 'functions.php';
	include $lng . 'english.php';
	include $tpl . 'header.php';