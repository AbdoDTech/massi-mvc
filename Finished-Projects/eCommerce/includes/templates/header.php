<!DOCTYPE html>
<html>
<head>

	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php getTitle() ?></title>
	<link rel="stylesheet" href="<?php echo $css ?>jquery-ui.css">
	<link rel="stylesheet" href="<?php echo $css ?>jquery.selectBoxIt.css">
	<link rel="stylesheet" href="<?php echo $css ?>font-awesome.min.css">
	<link rel="stylesheet" href="<?php echo $css ?>bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $css ?>design.css">

	<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body>
	
	<div class="uper-bar">
		<div class="container">

			<a href="login.php">
				<span class="pull-left logo">LOGO-SHOP</span>
			</a>
			
			<?php if(isset($_SESSION['User_Name'])) { ?>
						
					<div class="btn-group pull-right">
						<span class="btn dropdown-toggle log-drop" data-toggle="dropdown">
							<?php echo $_SESSION['User_Name']?>
							<span class="caret"></span>
						</span>
							<ul class="dropdown-menu">
								<li><a href="profile.php">Profile</a></li>
								<li><a href="new-ad.php">New-Add</a></li>
								<li><a href="logeout.php">Logout</a></li>
							</ul>
					</div>

			<?php }else { ?>

					<a href="login.php">
						<span class="pull-right">Login/Signup</span>
					</a>

			<?php } ?>

		</div>
	</div>

	

	<nav class="navbar navbar-inverse">

		<div class="container">
		<!-- Brand and toggle get grouped for better mobile display -->
			<div class="navbar-header">
			  <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#app-nav" aria-expanded="false">
			    <span class="sr-only">Toggle navigation</span>
			    <span class="icon-bar"></span>
			    <span class="icon-bar"></span>
			    <span class="icon-bar"></span>
			  </button>
			  <a class="navbar-brand d-p" href="index.php">HOME</a>
			</div>


			<div class="collapse navbar-collapse navbar-right" id="app-nav">

			  <ul class="nav navbar-nav">

			  	<?php

			    $cats = getCat('*', 'categories', 'ID');

			    foreach($cats as $cat) {

			    	echo '<li><a href="Categories.php?itemid=' . $cat['ID'] . '&ctname=' .  str_replace(' ', '-',$cat['Name']) . '">' . $cat['Name'] . '</a></li>';

			    	//echo '<li><a href="logeout.php">logout</a></li>';

			    }

			    ?>

			  </ul>
			  
			  <ul class="nav navbar-nav navbar-right">
			    
			   

			  </ul>

			</div>

		</div>

	</nav>