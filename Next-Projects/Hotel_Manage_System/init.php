<?php 

	ini_set('display_errors', 'On');

	error_reporting(E_ALL);

	include 'connect.php';

	$sessionuser = '';

	if(isset($_SESSION['User_Name'])) {
		$sessionuser = $_SESSION['User_Name'];
	}

	$tem = 'includs/templates/';

	$func = 'includs/functions/';

	$css = 'layout/css/';

	$js = 'layout/js/';

	include $func . 'functions.php';

	include $tem . 'header.php';