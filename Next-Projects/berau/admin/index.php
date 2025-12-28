<?php
include_once 'inc/header.php';
if(isset($_SESSION['is_logged']) && $_SESSION['is_logged'] == TRUE){
?>

<body style="color: #797979">

    <div id="wrapper">

        <!-- Include NavBar -->
        <?php include_once 'inc/navbar.php'; ?>

        <!-- Page Content wrapper The Close Tag In The Footer -->
        <div id="page-wrapper">

	        <?php
	        
	        if(!isset($_GET['action'])){
	        	include_once 'pages/main-page.php';
	        }elseif(isset($_GET['action'])){
	        	$page = $_GET['action'];
	        	include_once 'pages/'.$page.'.php';
	        }
            
 
	include_once 'inc/footer.php'; 
}else{
	header('location: login.php');
}
?>