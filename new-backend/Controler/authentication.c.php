<?php

if(isset($_POST['log-in']) && is_string($_POST['log-in'])) {

    /* include initializ file */
    include '../App/init.php';

    /* set recieved info */
    $phone      = $_POST['phone'];
    $passw      = $_POST['password'];
    $authen->setInput($phone, $passw);

    /* check if user exist and make him logged */
    $result = $authen->loginUser();

    /* stay logged coockie */
    if($result['status'] == 1 && !empty($_POST['stay-loged'])){
        $id = $result['id'];
        setcookie('dely-loged', $id, time() + (86400 * 30), "/");
    }
    echo json_encode($result);
    die();

/* check the type of post signup */
}elseif(isset($_POST['subscribe']) && is_string($_POST['subscribe'])) {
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
    die();
}else {
    echo 'you will be redirected to home page';
    die();
}
?>