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
    header("Location: index.php");
}

$login 	   	= new Login();
$delete		= new Delete();
$Register  	= new Register();
$client   	= new Client();
$admins 	= new Admins();
$category  	= new Category();
$product	= new Product();
$orders	 	= new Orders();
$sells	 	= new Sells();
$purchase	= new Purchase();
$resource	= new Sources();
$partners	= new Partners();
$messages	= new Messages();
$layout		= new Layout();

/* page names */
if(isset($_SESSION['admin']) && $_SESSION['admin']['position'] != 'livreur'){
	$my_page_name = (isset($_GET['content']) && file_exists('Views/'.$_GET['content'].'.php')) ? $_GET['content'] : 'main-page';
}elseif(isset($_SESSION['admin']) && $_SESSION['admin']['position'] == 'livreur'){
	$my_page_name = 'delivry';
}else{
	$my_page_name = 'login';
}
?>