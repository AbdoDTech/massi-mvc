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


$client 	= new Client();
$bill		= new Bill();
$car  		= new Car();
$diagnostic = new Diagnostic();

?>