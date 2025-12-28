<?php

	session_start();

	if(isset($_SESSION['UserName'])) {

		$pagetitle = "comments";

		include 'init.php';

		$do = isset($_GET['action']) ? $_GET['action'] : 'manage';

		if($do == 'manage') { 

			$stmt = $con->prepare("SELECT comments.*, items.Name, users.UserName FROM comments
		  
								   INNER JOIN items ON items.item_ID = comments.Item_ID
								   		
								   INNER JOIN users ON users.UserID = comments.User_ID");
			$stmt->execute();
			$comm = $stmt->fetchAll();

			?>
			<h1 class="text-center">Manage Comments</h1>
			<div class="container">
				<div class="table-responsive">
					<table class="main-table table text-center table-bordered">
						<tr>
							<td>#ID</td>
							<td>Comment</td>
							<td>Item Name</td>
							<td>User Name</td>
							<td>Add Date</td>
							<td>Control</td>						
						</tr>

						<?php

							foreach ($comm as $com) {
								
								echo '<tr>';
									echo '<td>' . $com['C_ID'] . '</td>';
									echo '<td>' . $com['Comment'] . '</td>';
									echo '<td>' . $com['Name'] . '</td>';
									echo '<td>' . $com['UserName'] . '</td>';
									echo '<td>' . $com['Comment_Date'] . '</td>';
									echo '<td>
											<a href="comments.php?action=edit&commentid=' . $com['C_ID'] . '" class="btn btn-success">Edite</a>
											<a href="comments.php?action=delete&commentid=' . $com['C_ID'] . '" class="btn btn-danger confirm">Delete </a>';

									if($com['Status'] == 0) {

										echo '<a href="comments.php?action=activate&commentid=' . $com['C_ID'] . '" class="btn btn-primary activate"> Activate</a>';

									} 
									
									echo '</td>';
								echo '</tr>';

							}

						?>
						
					</table>
				</div>

			</div>

		<?php
		
		}elseif($do == 'edit'){ 

			$commentid = isset($_GET['commentid']) && is_numeric($_GET['commentid']) ? intval($_GET['commentid']) : 0;

			$stmt = $con->prepare("SELECT * FROM comments WHERE C_ID = ? LIMIT 1 ");
			$stmt->execute(array($commentid ));
			$comm = $stmt->fetch();
			$count = $stmt->rowCount();

			if($count > 0) { ?>
			 
			<h1 class="text-center">Edite comment</h1>

			<div class="container">
				<form class="form-horizontal" action="?action=Update" method="POST">
					<input type="hidden" name="commentid" value="<?php echo $commentid ?>">
					<!--start username field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">comment</label>
						<div class="col-sm-10 col-md-4">
							<textarea class="form-control" name="comment" required='required'><?php echo $comm['Comment']?></textarea>
						</div>
					</div>
					<!--end username field-->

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

				$commentid = $_POST['commentid'];

				$comment = $_POST['comment'];
				
								
				$formerrors = array();
							
				if(empty($comment)) {

					$formerrors[] = 'Comment Cant Be Empty';

				}

				foreach($formerrors as $error){

					echo "<div class='text-center alert alert-danger'>" . $error . "</div>";

				}

				if(empty($formerrors)) {

						$stmt = $con->prepare("UPDATE comments SET Comment = ? WHERE C_ID = ?");
						$stmt->execute(array($comment, $commentid));

						$theMsg = "<p class='text-center alert alert-success'>youre Comment Updated Successfuly</p>";
				
						redrictHome($theMsg, 'back');

				}

			}else {

				echo 'sorry you cant browse this page derectly';

			}

			echo "</div>";

		} elseif($do == 'delete') {

			echo "<div class='container'>";

			echo "<h1 class='text-center'>Member Delete </h1>";

				$commentid = isset($_GET['commentid']) && is_numeric($_GET['commentid']) ? intval($_GET['commentid']) : 0;

				$chek = checkItems('C_ID', 'comments', $commentid);

				if($chek > 0) {

					$stmt = $con->prepare("DELETE FROM comments WHERE C_ID = :zcomid");
					$stmt->bindParam("zcomid", $commentid); 
					$stmt->execute();

					$theMsg = "<p class='text-center alert alert-success'>Deleted</p>";

					redrictHome($theMsg, 'back');					

				} else{

					$theMsg = '<div class="alert alert-danger">You Already Delete This Comment </div>';

					redrictHome($theMsg, 'back');
				}
			echo "</div>";

		} elseif($do == 'activate'){

			echo "<div class='container'>";

			echo "<h1 class='text-center'>Comment Approved </h1>";

				$commentid = isset($_GET['commentid']) && is_numeric($_GET['commentid']) ? intval($_GET['commentid']) : 0;

				$chek = checkItems('C_ID', 'comments', $commentid);

				if($chek > 0) {

					$stmt = $con->prepare("UPDATE comments SET Status = 1 WHERE C_ID = ?");
					 
					$stmt->execute(array($commentid));

					$theMsg = "<p class='text-center alert alert-success'>The Comment Has Activated</p>";

					redrictHome($theMsg, 'back');					

				} else{

					$theMsg = '<div class="alert alert-danger">You Already Activate This Comment </div>';

					redrictHome($theMsg, 'back');
				}
			echo "</div>";

		}

		include $tpl . 'footer.php';

	}  else {

		header('location: index.php');

	}
