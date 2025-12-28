<?php
/* include html header and init file */
include_once 'inc/templates/header.php'; 
if(isset($_SESSION['admin']) && $_SESSION['admin_log'] == TRUE && $_SESSION['admin']['position'] != 'livreur'){

    include_once 'inc/templates/navbar.php';
    echo '<div id="wrapper">';
    include_once 'inc/templates/sidebar.php';
    echo '<div id="page-wrapper" class="all-size">';
        /***** Redirect Function *****/
        if(isset($_GET['content'])) {
            /******* page name *******/
            $content = $_GET['content'];
            /******* check if file exists and include it if not redirect to home page *******/
            if(file_exists('Views/'.$content.'.php') == 1) {
                /******* include requested page *******/
                include_once 'Views/'.$content.'.php';
            }else {
                /******* include home page *******/
                include_once 'Views/main-page.php';
            }
        }else {
            /******* include home page *******/
            include_once 'Views/main-page.php';
        }

}elseif(isset($_SESSION['admin']) && $_SESSION['admin_log'] == TRUE && $_SESSION['admin']['position'] == 'livreur') {
    /******* include login page *******/
    include_once 'Views/delivry.php';
}else{
    /******* include login page *******/
    include_once 'Views/login.php';
}
/******* include the footer *******/
include_once 'inc/templates/footer.php';
?>