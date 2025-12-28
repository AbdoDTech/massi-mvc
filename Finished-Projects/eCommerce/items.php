<?php 	
	
	include 'init.php';

	$itemid = isset($_GET['itemid']) && is_numeric($_GET['itemid']) ? intval($_GET['itemid']) : 0;

	/* Select item and categorie and user of this item */

	$stmt = $con->prepare("SELECT items.*, categories.Name AS cat_name, users.UserName FROM items 
							INNER JOIN categories ON categories.ID = items.Cat_ID 
							INNER JOIN users ON users.UserID = items.Member_ID 
							WHERE item_ID = ?");


	$stmt->execute(array($itemid ));

	$count = $stmt->rowCount();

	if($count > 0) {

		$row = $stmt->fetch();

		?>

			<h1 class="text-center"><?php echo $row['Name'] ?></h1>

			<div class="container">
				<div class="row massi">
					<div class="col-md-3">
						<img class="img-responsive img-thumbnail" src="avatar2.png" alt="image" />
					</div>
					<div class="col-md-9">
						<h2>Name: <?php echo $row['Name'] ?></h2>
						<p>Description: <?php echo $row['Description'] ?></p>
						<ul class="list-unstyled">
							<li>Made in: <?php echo $row['Country_Made'] ?></li>
							<li>Price: $<?php echo $row['Price'] ?></li>
							<li>categorie: <?php echo $row['cat_name'] ?></li>
							<li>By: <?php echo $row['UserName'] ?></li>
						</ul>
					</div>
				</div>
			
				<hr>

				<?php if(isset($_SESSION['User_Name'])) {  ?>

					<div class="row">
						<div class="col-md-offset-3">
							<div class="items-comment">
								<h3>Add Your Comment</h3>
								<form action="<?php echo $_SERVER['PHP_SELF'] . '?itemid=' . $row['item_ID'] ?>" method="POST">
									<textarea class="form-control" name="comment"></textarea>
									<input type="submit" name="" value="Partager">
								</form>

							</div>
						</div>
						
					</div>

				<?php

					if($_SERVER['REQUEST_METHOD'] == 'POST') {
						
						$comment = filter_var($_POST['comment'], FILTER_SANITIZE_STRING);

						$userid = $_SESSION['UserID'];

						if(!empty($comment)) {

							$stmt2 = $con->prepare("INSERT INTO comments(Comment, Status, Comment_Date, Item_ID, User_ID) 
													values(:zcomment, 0, now(), :zitemid, :zuserid)");
							$stmt2->execute(array('zcomment' => $comment, 'zitemid' => $itemid, 'zuserid' => $userid));

						}else {
							echo '<span>You have a Probleme in your comment try again !!!</span>';
						}

					}

				}else {

					echo '<a href="login.php">Login</a> To Comment';

				}

				 ?>

				<hr>

				<div class="row">
					<div class="col-md-offset-3 show">
						
						<?php 

							$stmt3 = $con->prepare("SELECT comments.*, users.UserName FROM comments
								   		
								   					INNER JOIN users ON users.UserID = comments.User_ID WHERE Item_ID = ? ORDER BY C_ID DESC");

							$stmt3->execute(array($itemid ));

							$comm = $stmt3->fetchAll();

							foreach($comm as $com) {

								echo '<div class="bd-comment">';

									echo '<div class="imag">';

										echo '<img src="avatar2.png" class="img-responsive" />';

									echo '</div>';

									echo '<h4>' . $com['UserName'] . '</h4>';

									echo '<div class="fix"></div>';

									echo '<p>' . $com['Comment'] . '</p>';

									echo '<span class="text-right">' . $com['Comment_Date'] . '</span>';

								echo '</div>';

							}

						?>

					</div>
				</div>
			</div>

		<?php
	
	}else {

		echo 'hello';

	}
	 
	include $tpl . 'footer.php';