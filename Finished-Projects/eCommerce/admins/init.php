<?php

 //databass conection

	include 'connect.php';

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

 // include Navbar in All Except The one with $navbar

	if(!isset($navbar)) {include $tpl . 'nav-bar.php';}

	
