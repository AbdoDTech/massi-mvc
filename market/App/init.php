<?php
/* SESSION Start */
session_start();
/* Include DataBass Interface & Configeration File */
include_once __DIR__.'/../Core/config.php';
include_once __DIR__.'/../App/interfaces/InterfaceDatabase.php';

/* Classes Auto Load */
spl_autoload_register(function($name){
    require_once __DIR__."/../Classes/{$name}.class.php";
});

/* Logout Function */
if (isset($_GET['logout']) && $_GET['logout'] == 'yes'){
	session_unset();
    session_destroy();
    if(isset($_COOKIE['dely-loged'])){setcookie('dely-loged', $_SESSION['user']['id'], time() - 3600, "/");}
    header("Location: index.php");
    die();
}

$authen    = new Authen();
$client    = new Client();
$category  = new Category();
$product   = new Product();
$orders	   = new Orders();
$review	   = new Review();
$cart	   = new Cart();
$payment   = new Payment();
$profil    = new Profil();
$myList	   = new WishList();
$layout	   = new Layout();
$partners  = new Partners();

/* start set visiteur info */
if(!isset($_SESSION['visitor']) && !isset($_SESSION['user'])){
	if(isset($_COOKIE['dely-loged'])){
		$id = $_COOKIE['dely-loged'];
		$authen->logUserDynamic($id);

	}elseif(!isset($_COOKIE['dely-loged']) && isset($_COOKIE['dely-vst'])){
		$_SESSION['visitor'] = $_COOKIE['dely-vst'];
		setcookie('dely-vst', $_SESSION['visitor'], time() + (86400 * 30), "/");

	}elseif(!isset($_COOKIE['dely-loged']) && !isset($_COOKIE['dely-vst'])){	
		/*if(count($_COOKIE) > 0){}*/
		$result = $authen->insertVisiteur();
		$_SESSION['visitor'] = $result;
		setcookie('dely-vst', $_SESSION['visitor'], time() + (86400 * 30), "/");
	}
}

/* get user id */
$client_id = isset($_SESSION['user']) ? $_SESSION['user']['id'] : $_SESSION['visitor'];

/* select categories for the navebar */
$nav_categories = $category->selectCategorys(' WHERE cat_level = 0');

/* get page name */
$pages = (explode(".",basename($_SERVER['PHP_SELF'])));
$pageName = $pages[0];

/* page info */
$TageLine = $layout->selectLayout();
?>