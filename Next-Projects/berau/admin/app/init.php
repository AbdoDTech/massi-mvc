<?php

ob_start();

/* SESSION Start */
session_start();

/* Include DataBass Interface & Configeration File */
include_once __DIR__.'/../core/config.php';
include_once __DIR__.'/../app/interfaces/InterfaceDatabase.php';

/* Classes Auto Load */
spl_autoload_register(function($name){
    require_once __DIR__."/../Classes/{$name}.class.php";
});

/* Logout Function */
if (isset($_GET['logout']) && $_GET['logout'] == 'yes'){
	session_unset();
    session_destroy();
    header("Location: login.php");
}

/* Call Classes */
$login 	   = new Login();
$users 	   = new Users();
$globfunc  = new Globfunc();
$clients   = new Client();
$cate	   = new Category();
$resources = new Resource();

/* Pgination Settings */
if(!isset($_GET['page']))
    $page = 1;
else 
    $page = (int)$_GET['page'];

/* Set Pagination Settings */
$start_from = ($page-1) * PERPAGE;
?>