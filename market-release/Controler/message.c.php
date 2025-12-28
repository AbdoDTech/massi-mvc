<?php
if(isset($_POST['review']) && isset($_POST['nom'])){
	/* include initializ file */
    include '../App/init.php';
	/* Filter Inputs */
	$name = filter_var($_POST['nom'], FILTER_SANITIZE_STRING);
	$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
	$title = filter_var($_POST['title'], FILTER_SANITIZE_STRING);
	$message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);
	/* Set Inputs To Class */
	$review->setMsgInfo($name, $email, $title, $message);
	/* Answer Sender */
	$respons = $review->insertMsg();
	echo json_encode($respons);
}else{
	echo json_encode('what you want !!');
}