<?php

/* check the type of post login */
if(isset($_POST['log-in'])) {
    /* include initializ file */
    include '../App/init.php';
    /* set recieved info */
	$email 	    = $_POST['user-name'];
	$passw 		= $_POST['password']; 
	$login->setInput($email, $passw);
    /* check if user exist and make him logged */
    $result = $login->DisplayError();
    echo json_encode($result);
    die();
/* check the type of post signup */
}else {
    header('location: ../index.php');
}

?>