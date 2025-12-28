<?php 

	session_start();


	if(isset($_SESSION['user'])) {

		include 'init.php';


		








	} else {

		header('location: index.php');

	}

	include $tem . 'footer.php';