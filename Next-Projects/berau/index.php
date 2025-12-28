<?php include_once 'inc/header.php'; ?>

<body>
    <!-- ***** Preloader Start ***** -->
    <div id="preloader">
        <div class="mosh-preloader"></div>
    </div>

    <!-- ***** Header Area Start ***** -->
    <?php include_once 'inc/navbar.php'; 
     if(!isset($_GET['action'])){ 
        include_once 'views/main-page.php'; 
    }elseif($_GET['action'] == 'intermediat'){ 
        include_once 'views/intermediat.php';
    }elseif($_GET['action'] == 'result'){
        include_once 'views/result.php';
    }elseif($_GET['action'] == 'lock'){
        include_once 'views/lock.php';
    }else{
        header('location: index.php');
    }

    
include_once 'inc/footer.php'; ?>