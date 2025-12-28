<?php

include 'connect.php';

$numid = $_GET['id']; 

$stmt = $con->prepare("DELETE FROM users WHERE id = ?");

$stmt->execute(array($numid));

include 'select.php';

?>