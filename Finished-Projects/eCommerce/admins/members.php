<?php

	session_start();

	if(isset($_SESSION['UserName'])) {

		$pagetitle = "members";

		include 'init.php';

		$do = isset($_GET['action']) ? $_GET['action'] : 'manage';

		if($do == 'manage') { 

			$query = '';

			if(isset($_GET['page']) && $_GET['page'] == 'pending') {

				$query = 'AND Regstatus = 0';

			} 

			$stmt = $con->prepare("SELECT * FROM users WHERE GroupID != 1 $query");
			$stmt->execute();
			$rows = $stmt->fetchAll();

			?>
			<h1 class="text-center">Manage Member</h1>
			<div class="container">
			<div class="table-responsive">
				<table class="main-table table text-center table-bordered">
					<tr>
						<td>#ID</td>
						<td>Image</td>
						<td>Username</td>
						<td>Full Name</td>
						<td>Email</td>
						<td>Registred Date</td>
						<td>Control</td>						
					</tr>

					<?php

						foreach ($rows as $row) {
							
							echo '<tr>';
								echo '<td>' . $row['UserID'] . '</td>';
								echo '<td>';

								if(!empty($row['avatar'])) {
								
								echo '<img class="img-responsive center-block" src="uploides\avatars\\' . $row['avatar'] . '"/>';
									
								} else {

									echo '<img class="img-responsive center-block" src="uploides\avatars\standard-male.jpg"/>';

								}

								echo '</td>';
								echo '<td>' . $row['UserName'] . '</td>';
								echo '<td>' . $row['FullName'] . '</td>';
								echo '<td>' . $row['Email'] . '</td>';
								echo '<td>' . $row['Date'] . '</td>';
								echo '<td>
									<a href="members.php?action=edit&userid=' . $row['UserID'] . '" class="btn btn-success">Edite</a>
									<a href="members.php?action=delete&userid=' . $row['UserID'] . '" class="btn btn-danger confirm">Delete </a>';

								if($row['Regstatus'] == 0) {

									echo '<a href="members.php?action=activate&userid=' . $row['UserID'] . '" class="btn btn-primary activate"> Activate</a>';

								}


								echo '</td>';
							echo '</tr>';

						}

					?>
					
				</table>
			</div>

			<a href="members.php?action=add" class="btn btn-primary"><i class="fa fa-plus"></i> Add New Member</a>
			</div>

		<?php

		} elseif($do == 'add') { 

		?>

    		<h1 class="text-center">Add New Member</h1>

			<div class="container">
				<form class="form-horizontal" action="?action=insert" method="POST" enctype="multipart/form-data">
					<!--start username field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">UserName</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="text" name="user" required='required'>
						</div>
					</div>
					<!--end username field-->

					<!--start password field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Password</label>
						<div class="col-sm-10 col-md-4">
							
							<input class="form-control" type="password" name="pass" required='required'> 
						</div>
					</div>
					<!--end password field-->

					<!--start email field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Email</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="email" name="email" required='required'>
						</div>
					</div>
					<!--end email field-->

					<!--start fullname field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Full Name</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="text" name="full" required='required'>
						</div>
					</div>
					<!--end fullname field-->

					<!--start avatar field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Image</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="file" name="avatar">
						</div>
					</div>
					<!--end avatar field-->

					<!--start submit field-->
					<div class="form-group">					
						<div class="col-md-4 col-sm-offset-2">
							<input class="btn btn-danger btn-lg" type="submit" name="submit" value="Create Acount">
						</div>
					</div>
					<!--end submit field-->

				</form>
			</div>

		<?php


		} elseif($do == 'insert'){

			if ($_SERVER['REQUEST_METHOD'] == 'POST') {

				echo '<div class="container">';
				
				echo '<h1 class="text-center">Your Acounte Created </h1>';

				$avatarname = $_FILES['avatar']['name'];

				$avatartype = $_FILES['avatar']['type'];

				$avatarsize = $_FILES['avatar']['size'];

				$avatartmp_name = $_FILES['avatar']['tmp_name'];

				$avatar_Alw_Ext = array('jpeg', 'jpg', 'png', 'gif');

				$avatarexp = explode('.', $avatarname);

				$avatarExtension = strtolower(end($avatarexp));
				
				$user 	= $_POST['user'];

				$pass   = $_POST['pass']; 

				$email  = $_POST['email'];

				$name   = $_POST['full'];

				$hashpass = sha1($_POST['pass']);

				
				
				$formerrors = array();
							
				if(strlen($user) < 4) {

					$formerrors[] = 'UserName Cant Be Small Than 4';

				}

				if(empty($user)) {

					$formerrors[] = 'UserName Cant Be Empty';

				}

				if(empty($pass)) {

					$formerrors[] = 'Password Cant Be Empty';

				}

				if(empty($email)) {

					$formerrors[] = 'Email Cant Be Empty';

				}

				if(empty($name)) {

					$formerrors[] = 'FullName Cant Be Empty';

				}

				if(!empty($avatarname) && !in_array($avatarExtension, $avatar_Alw_Ext)) {

					$formerrors[] = 'This Extension Is Not Allowed';

				}

				if($avatarsize > 4194304) {

					$formerrors[] = 'image size can\'t be larger than 4MB';

				}

				foreach($formerrors as $error){

					echo "<div class='text-center alert alert-danger'>" . $error . "</div>";

				}

				if(empty($formerrors)) {

					$avatar = rand(0, 100000) . '_' . $avatarname;

					move_uploaded_file($avatartmp_name, "uploides\avatars\\" . $avatar);

					$Check = checkItems("UserName", "users", $user);

					if($Check == 1) {

						$theMsg = "<div class='text-center alert alert-danger'>sorry this UserName Has Ben Taken </div>";

						redrictHome($theMsg, 'back');

					} else {

						$stmt = $con->prepare( "INSERT INTO users(UserName, Password, FullName, Email, Regstatus, Date, avatar) VALUES(:zuser, :zpass, :zname, :zmail, 1, now(), :zavatar)" );
						$stmt->execute(array('zuser' => $user, 'zpass' => $hashpass, 'zname' => $name, 'zmail' => $email, 'zavatar' => $avatar));

						$theMsg = "<div class='text-center alert alert-success'>" . $stmt->rowCount() . "Almost Done </div>";

						redrictHome($theMsg, 'back');

					}
					
				}
				
				echo '</div>';

			}else {

				$theMsg = "<div class='text-center alert alert-danger'>sorry you cant browse this page derectly</div>";

				echo "<div class='container'>";

				redrictHome($theMsg);

				echo "</div>";
			}

		}elseif($do == 'edit'){ 

			$userid = isset($_GET['userid']) && is_numeric($_GET['userid']) ? intval($_GET['userid']) : 0;

			$stmt = $con->prepare("SELECT * FROM users WHERE UserID = ? LIMIT 1 ");
			$stmt->execute(array($userid ));
			$row = $stmt->fetch();
			$count = $stmt->rowCount();

			if($count > 0) { ?>
			 
			<h1 class="text-center">Edite Your Profil</h1>

			<div class="container">
				<form class="form-horizontal" action="?action=Update" method="POST" enctype="multipart/form-data">
					<input type="hidden" name="userid" value="<?php echo $userid ?>">
					<!--start username field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">UserName</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="text" name="user" value="<?php echo $row['UserName']?>" autocomplete="off"  required='required'>
						</div>
					</div>
					<!--end username field-->

					<!--start password field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Password</label>
						<div class="col-sm-10 col-md-4">
							<input type="hidden" name="oldpass" value="<?php echo $row['Password']?>">
							<input class="form-control" type="password" name="newpass" placeholder="password" autocomplete="new-password"> 
						</div>
					</div>
					<!--end password field-->

					<!--start email field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Email</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="email" name="email" value="<?php echo $row['Email']?>" autocomplete="off" required='required'>
						</div>
					</div>
					<!--end email field-->

					<!--start fullname field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Full Name</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="text" name="full" value="<?php echo $row['FullName']?>" autocomplete="off" required='required'>
						</div>
					</div>
					<!--end fullname field-->

					<!--start avatar field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Image</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="file" name="avatar">
						</div>
					</div>
					<!--end avatar field-->

					<!--start submit field-->
					<div class="form-group">					
						<div class="col-md-4 col-sm-offset-2">
							<input class="btn btn-danger btn-lg" type="submit" name="submit" value="Save">
						</div>
					</div>
					<!--end submit field-->

				</form>
			

			<?php }else{
			
				echo 'thers no user';
			
			}

			echo "</div>";
			
		}elseif($do == 'Update') {

			echo "<div class='container'>";

			echo '<h1 class="text-center">Update Info</h1>';

			if($_SERVER['REQUEST_METHOD'] == 'POST') {

				$avatarname = $_FILES['avatar']['name'];

				$avatartype = $_FILES['avatar']['type'];

				$avatarsize = $_FILES['avatar']['size'];

				$avatartmp_name = $_FILES['avatar']['tmp_name'];

				$avatar_Alw_Ext = array('jpeg', 'jpg', 'png', 'gif');

				$avatarexp = explode('.', $avatarname);

				$avatarExtension = strtolower(end($avatarexp));

				$userid = $_POST['userid'];

				$username = $_POST['user'];

				$email = $_POST['email'];

				$fullname = $_POST['full'];

				// Change Password

				$password = empty($_POST['newpass']) ? $password = $_POST['oldpass'] : $password = sha1($_POST['newpass']);

				$formerrors = array();
							
				if(strlen($username) < 4) {

					$formerrors[] = 'UserName Cant Be Small Than 4';

				}

				if(empty($username)) {

					$formerrors[] = 'UserName Cant Be Empty';

				}

				if(empty($email)) {

					$formerrors[] = 'Email Cant Be Empty';

				}

				if(empty($fullname)) {

					$formerrors[] = 'FullName Cant Be Empty';

				}

				if(!empty($avatarname) && !in_array($avatarExtension, $avatar_Alw_Ext)) {

					$formerrors[] = 'This Extension Is Not Allowed';

				}

				if($avatarsize > 4194304) {

					$formerrors[] = 'image size can\'t be larger than 4MB';

				}

				foreach($formerrors as $error){

					$theMsg = "<div class='text-center alert alert-danger'>" . $error . "</div>";

					redrictHome($theMsg, 'back');

				}

				if(empty($formerrors)) {

					$avatar = rand(0, 100000) . '_' . $avatarname;

					move_uploaded_file($avatartmp_name, "uploides\avatars\\" . $avatar);

					$stmt = $con->prepare("SELECT * FROM users WHERE UserName = ? AND UserID != ?");
					$stmt->execute(array($username, $userid ));
					$row = $stmt->rowCount();

					if($row == 0){					

					$stmt = $con->prepare("UPDATE users SET UserName = ?, Email = ?, FullName = ?, Password = ?, avatar = ? WHERE UserID = ?");
					$stmt->execute(array($username, $email, $fullname, $password, $avatar, $userid));

					$theMsg = "<p class='text-center alert alert-success'>youre Info Updated Successfuly</p>";
			
					redrictHome($theMsg, 'back');

					}else {

						$theMsg = "<p class='text-center alert alert-danger'>Sorry This UserName Has Ben Taken</p>";
			
						redrictHome($theMsg, 'back');

					}

				}

			}else {

				echo 'sorry you cant browse this page derectly';

			}

			echo "</div>";

		} elseif($do == 'delete') {

			echo "<div class='container'>";

			echo "<h1 class='text-center'>Member Delete </h1>";

				$userid = isset($_GET['userid']) && is_numeric($_GET['userid']) ? intval($_GET['userid']) : 0;

				$chek = checkItems('userid', 'users', $userid);

				if($chek > 0) {

					$stmt = $con->prepare("DELETE FROM users WHERE UserID = :zuser");
					$stmt->bindParam("zuser", $userid); 
					$stmt->execute();

					$theMsg = "<p class='text-center alert alert-success'>Deleted</p>";

					redrictHome($theMsg, 'back');					

				} else{

					$theMsg = '<div class="alert alert-danger">You Already Delete This User </div>';

					redrictHome($theMsg, 'back');
				}
			echo "</div>";

		} elseif($do == 'activate'){

			echo "<div class='container'>";

			echo "<h1 class='text-center'>Member Delete </h1>";

				$userid = isset($_GET['userid']) && is_numeric($_GET['userid']) ? intval($_GET['userid']) : 0;

				$chek = checkItems('userid', 'users', $userid);

				if($chek > 0) {

					$stmt = $con->prepare("UPDATE users SET Regstatus = 1 WHERE UserID = ?");
					 
					$stmt->execute(array($userid));

					$theMsg = "<p class='text-center alert alert-success'>The User Has Activated</p>";

					redrictHome($theMsg, 'back');					

				} else{

					$theMsg = '<div class="alert alert-danger">You Already Activate This User </div>';

					redrictHome($theMsg, 'back');
				}
			echo "</div>";

		}

		include $tpl . 'footer.php';

	}  else {

		header('location: index.php');

	}

