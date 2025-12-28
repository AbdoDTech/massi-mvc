<?php 
    include_once 'App/init.php'; 
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <!-- Title -->
    <title><?php echo $TageLine['site_name']; ?></title>

    <!-- Favicon -->
    <link rel="icon" href="Admin/uplaod/layout/<?php echo $TageLine['site_logo'];?>">
    
    <!-- link Used Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Modak&family=Texturina:wght@800&family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <!-- normalize file -->
    <link href="Libs/css/vendor/normalize.css" rel="stylesheet">

    <!-- Font-awesome -->
    <link href="Libs/css/vendor/font-awesome.min.css" rel="stylesheet">

    <!-- page styling -->
    <link href="Libs/css/maps/<?php echo $pageName;  ?>.css" rel="stylesheet">

    <!-- jQuery-2.2.45 js -->
    <script src="Libs/js/jquery-2.2.45.min.js"></script>
</head>
<!-- Page Preloader -->
<div class="larg-preloader" id="page-loader">
    <div class="animating" id="animating">
        <img src="Libs/images/preloader.gif">
    </div>
</div>