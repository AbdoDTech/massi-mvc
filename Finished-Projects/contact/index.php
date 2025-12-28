<?php

	//Check If User Come From Request

	if($_SERVER['REQUEST_METHOD'] == 'POST') {

		//Assign Variables

		$user 	 = $_POST['username'];
		$mail 	 = $_POST['email'];
		$cell 	 = $_POST['cellphone'];
		$msg = $_POST['message'];

		// Creating Array Of Errors
		$formErrors = array();
		if(strlen($user) <= 3) {
			$formErrors[] = 'Username Must Be Larger Than 3';
		}
		if(strlen($msg) < 100) {
			$formErrors[] = 'Message Must Be Larger Than 100 char';
		}
		$header = 'From: ' . $mail . '\r\n';
		$email = 'sahimasssi@gmail.com';
		if (empty($formErrors)) {
			mail($email, 'Contact Form', $msg, $header);
			$user 	 = '';
			$mail 	 = '';
			$cell 	 = '';
			$msg 	 = '';
		}
	}

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
	<link href="https://fonts.googleapis.com/css?family=Dancing+Script:400,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css/style.css">
	
	<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body>
	
	<!--Start Form-->
		<div class="container" id="cros">
			<form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
				<h1 class="align-centre">Contact Form</h1>
				<?php if(!empty($formErrors)) { ?>	
					<div class="alert alert-info errorrs" role="start">
						<?php	
							foreach($formErrors as $error) {
								echo $error . '<br/>';
							}
						?>
					</div>
				<?php } ?>

				<div class="form-group">
					<input
						class="form-control" 
						type="text" 
						name="username" 
						placeholder="Tape Your Username"
						required="required"
						value="<?php if(isset($user)){echo $user;} ?>"
					>

					<i class="fa fa-user fa-fw"></i>
				</div>

				<input 

					class="form-control" 
					type="email" 
					name="email" 
					placeholder="Type Your Email"
					required="required"
					value="<?php if(isset($mail)){echo $mail;} ?>"
				>

				<i class="fa fa-envelope fa-aw"></i>

				<input 

					class="form-control" 
					type="text" 
					name="cellphone" 
					placeholder="Type Your Phone Number"
					required="required"
					value="<?php if(isset($cell)){echo $cell;} ?>"
				>

				<i class="fa fa-phone fa-aw"></i>

				<textarea

				  	class="form-control"
				  	name="message"
				  	placeholder="Write Somthing"
				  	required="required"
				  	value="<?php if(isset($msg)) {echo $msg;} ?>"
				
				></textarea>

				<input 

					type="submit" 					 
					class="my-btn" 
					value="Send Message"

				>

				<i class="fa fa-send fa-aw send-icon"></i>
			
			</form>

		</div>

	<!--End Form-->


	<script type="text/javascript" src="js/jquery-3.2.1.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
</body>
</html>