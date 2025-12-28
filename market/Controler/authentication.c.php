<?php

if(isset($_POST['user-name'])) {
    /* include initializ file */
    include '../App/init.php';
    /* set recieved info */
    $email      = $_POST['user-name'];
    $passw      = $_POST['password'];
    $authen->setInput($email, $passw);
    /* check if user exist and make him logged */
    $result = $authen->DisplayError();
    /* stay logged coockie */
    if($result['status'] == 1 && !empty($_POST['stay-loged'])){
        $id = $result['id'];
        setcookie('dely-loged', $id, time() + (86400 * 30), "/");
    }
    echo json_encode($result);
    die();
/* check the type of post signup */
}elseif(isset($_POST['adress'])) {
    include '../App/init.php';
    /* set recieved info in a variabels */
    $email   = $_POST['email'];
    $fname   = $_POST['first-name'];
    $adress  = $_POST['adress'];
    $phone   = $_POST['tel-num'];
    $passw   = $_POST['password'];
    /* send variables into registeration class */
    $authen->setSubscribeInfo($email, $fname, $adress, $phone, $passw);
    /* check if the registration completed */
    $result = $authen->VlidatUser();
    echo json_encode($result);
}else {
    echo 'no no no no !!';
    die();
}
?>