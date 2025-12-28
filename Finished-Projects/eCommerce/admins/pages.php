<?php

	 

	$do = isset($_GET['action']) ? $_GET['action'] : 'manage';

	// 

		
	if($do == 'manage') {

		echo 'welcome To Manage';

	} elseif ($do == 'update') {

		echo 'Welcome To Add';

	} elseif ($do == 'setting') {

		echo 'welcom here';

	} else {

		echo 'welcome To Manage';

		

	}

