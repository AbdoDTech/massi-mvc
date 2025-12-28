<?php

	include 'connect.php';

	$name = $_POST['user'];

	$pass = $_POST['pass'];

	$mail = $_POST['email'];

    $stmt = $con->prepare("INSERT INTO users(UserName, password, Email) VALUES(:zname, :zpass, :zmail)");

    $stmt->execute(array('zname' => $name, 'zpass' => $pass, 'zmail' => $mail));

    include 'select.php';

?>