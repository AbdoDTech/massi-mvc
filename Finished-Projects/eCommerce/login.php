<?php 

ob_start();

$navbar = "";
$pagetitle = "Login";

include 'init.php';

if(isset($_SESSION['User_Name'])) {

	header('location: index.php');

}



if ($_SERVER['REQUEST_METHOD'] == 'POST') {

	if(isset($_POST['login'])) {

		$username = $_POST['username'];
		$password = $_POST['password'];
		$hashedPass = sha1($password);

		// chek if the user exist in database

		$stmt = $con->prepare("SELECT UserID, UserName, Password FROM users WHERE UserName = ? AND Password = ?");
		$stmt->execute(array($username, $hashedPass ));
		$count = $stmt->rowCount();
		$row = $stmt->fetch();

		// Chek If Count == 1

		if($count > 0) {

			$_SESSION['User_Name'] = $username;
			$_SESSION['UserID'] = $row['UserID'];
			header('location: index.php');
			exit();

		}

	}else {

		$username 	= filter_var($_POST['username'], FILTER_SANITIZE_STRING);
		$name 	  	= filter_var($_POST['fullname'], FILTER_SANITIZE_STRING);
		$email 	  	= filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
		$password 	= filter_var($_POST['password'], FILTER_SANITIZE_STRING);
		$hashedPass = sha1($password);

		$Check = checkItems("UserName", "users", $username);

		$formerrors = array();

		if($Check == 1) {

			$formerrors[] = 'Sorry This User Name Has Ben Taken </br>';

		}
					
		if(strlen($username) < 4) {

			$formerrors[] = 'UserName Cant Be Small Than 4</br>';

		}

		if(empty($username)) {

			$formerrors[] = 'UserName Cant Be Empty</br>';

		}

		if(empty($password)) {

			$formerrors[] = 'Password Cant Be Empty</br>';

		}

		if(empty($email)) {

			$formerrors[] = 'Email Cant Be Empty</br>';

		}

		if(empty($name)) {

			$formerrors[] = 'FullName Cant Be Empty</br>';

		}

		
		if(empty($formerrors)) {

			$stmt = $con->prepare( "INSERT INTO users(UserName, Password, FullName, Email, Regstatus, Date) VALUES(:zuser, :zpass, :zname, :zmail, 0, now())" );
			$stmt->execute(array('zuser' => $username, 'zpass' => $hashedPass, 'zname' => $name, 'zmail' => $email));

			$_SESSION['User_Name'] = $username;
			header('location: profile.php');		

		}

	}

}

?>

	<div class="container login-page">

		<h1 class="text-center"><span class="selected" data-class="login">Login</span><span data-class="signup">Signup</span></h1>
		<form class="login" action="<?php echo $_SERVER['PHP_SELF'] ?>" method='POST'>
			<input class="form-control" type="text" name="username" placeholder="User Name">
			<input class="form-control" type="password" name="password" autocomplete="new-password"  placeholder="Password">
			<input class="btn btn-primary btn-block" name="login" type="submit" value="LogIn">
		</form>

		<form class="signup" action="<?php echo $_SERVER['PHP_SELF'] ?>" method='POST'>
			<input pattern=".{4,}" title="user name must be larger than 4 char" class="form-control" type="text" name="username" placeholder="User Name">
			<input class="form-control" type="text" name="fullname" placeholder="Your Full Name">
			<input class="form-control" type="email" name="email" placeholder="Email">
			<input class="form-control" type="password" name="password" autocomplete="new-password"  placeholder="Password">
			<input class="btn btn-primary btn-block" name="signup" type="submit" value="Signup">
		</form>

		<div class="text-center errors">

			<?php 

				if(!empty($formerrors)) {

					foreach($formerrors as $error){

						echo '<div class="error">';
						echo $error;
						echo '</div>';

					}
				}

		
			?>

		</div>

	</div>

<?php 

include $tpl . 'footer.php';


ob_end_flush();