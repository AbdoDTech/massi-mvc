<?php 

ob_start();

session_start();

	$navbar = "";

	if(isset($_SESSION['user'])) {

		header('location:dashboard.php');

	}

	include 'init.php';

	if($_SERVER['REQUEST_METHOD'] == 'POST') {

		$user = $_POST['username'];
		$password = $_POST['password'];
		$hashpass = sha1($password);

		$stmt = $con->prepare("SELECT User_ID, User_Name, Password FROM users WHERE User_Name = ? AND Password = ? AND Post = 1 LIMIT 1");
		$stmt->execute(array($user, $hashpass ));
		$row = $stmt->fetch();
		$count = $stmt->rowCount();


		if($count > 0) {

			$_SESSION['user'] = $row['User_Name'];
			$_SESSION['id'] = $row['User_ID'];

			header('location: dashboard.php');
			exit();

		} 

	}

	?>

		<div class="container">

			<div class="login-form">
				<h1 class="text-center">Admin Login</h1>
				<form class="form-group" action="<?php echo $_SERVER['PHP_SELF']?>" method="POST">
					<input class="form-control" type="text" name="username" required="required">

					<input class="form-control" type="password" name="password" required="required">

					<input type="submit" value="LogIn" class="btn btn-primary">

				</form>
			</div>

			<?php

			global $count;

			if($count == 0) {

			echo '<div class="error"> Wrong User Name Or Password Try Again</div>';

			} ?>

		</div>
<?php 

	include $tem . 'footer.php';	

	ob_end_flush();