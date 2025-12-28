<?php

if(isset($_POST['phone']) && is_numeric($_POST['phone'])) {
    /* include initializ file */
    include '../App/init.php';

    /* set recieved info */
    $phone      = $_POST['phone'];
    $passw      = $_POST['password'];
    $authen->setInput($phone, $passw);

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
    die();
}else {
    $check['msg'] = 'Numero Telephone ou mot de passe incorrect réessayer 222 ';
    $check['status'] = 0;
    echo json_encode($check);
    die();
}
?>