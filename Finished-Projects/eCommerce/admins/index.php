<?php ob_start(); ?>

<?php 
	
	session_start();

	$navbar = "";
	$pagetitle = "Home Page";

	if(isset($_SESSION['UserName'])) {

		header('location: dashboard.php');

	}

	include 'init.php';	

	// Chek If 

	if ($_SERVER['REQUEST_METHOD'] == 'POST') {

		$username = $_POST['user'];
		$password = $_POST['pass'];
		$hashedPass = sha1($password);

		// chek if the user exist in database

		$stmt = $con->prepare("SELECT UserID, UserName, Password FROM users WHERE UserName = ? AND Password = ? AND GroupID = 1 LIMIT 1");
		$stmt->execute(array($username, $hashedPass, ));
		$row = $stmt->fetch();
		$count = $stmt->rowCount();


		// Chek If Count == 1

		if($count > 0) {

			$_SESSION['UserName'] = $username;
			$_SESSION['id'] = $row['UserID'];
			header('location: dashboard.php');
			exit();

		}
	}
?>
	<h1 class='text-center'>Admin Login</h1>
	
	<form class="login" action="<?php echo $_SERVER['PHP_SELF'] ?>" method='POST'>

		<input class="form-control" type="text" name="user" placeholder="username" autocomplete="off">
		<input class="form-control" type="password" name="pass" placeholder="password" autocomplete="new-password">
		<input class="btn btn-primary btn-block" type="submit" name="submit" value="Login">
	
	</form>

<?php 
	include $tpl . 'footer.php';
?>	
<?php ob_end_flush(); ?>