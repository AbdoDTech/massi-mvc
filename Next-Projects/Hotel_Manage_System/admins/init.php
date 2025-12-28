<?php 

	ini_set('display_errors', 'On');

	error_reporting(E_ALL);

	include 'connect.php';

	$sessionuser = '';

	if(isset($_SESSION['user'])) {
		$sessionuser = $_SESSION['user'];
	}

	$tem = 'includs/templates/';

	$func = 'includs/functions/';

	$css = 'layout/css/';

	$js = 'layout/js/';

	include $func . 'functions.php';

	include $tem . 'header.php';

	
	if(!isset($navbar)) {include $tem . 'nav-bar.php';}