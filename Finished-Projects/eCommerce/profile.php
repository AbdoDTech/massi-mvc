<?php

	$pagetitle = "Profile";
		
	include 'init.php';	

	if(isset($_SESSION['User_Name'])) {

		$getUser = $con->prepare("SELECT * FROM users WHERE UserName = ?");	

		$getUser->execute(array($sessionuser ));

		$user = $getUser->fetch();

		?>

		<h1 class="text-center"><?php echo $sessionuser; ?> Profil</h1>

		<div class="information block">
			<div class="container">
				<div class="panel panel-default">
					<div class="panel-heading">
						My Info
					</div>
					<div class="panel-body">
						<ul class="list-unstyled">
							<li><span>Name</span> : 		<?php echo $user['UserName'];?> </li>
							<li><span>Full Name </span>:  <?php echo $user['FullName'];?> </li>
							<li><span>Email </span>: 		<?php echo $user['Email'];?> </li>
							<li><span>Date </span>: 		<?php echo $user['Date'];?> </li>
						</ul>
					</div>
				</div>
			</div>
		</div>

		<div class="my-ads">
			<div class="container block">
				<div class="panel panel-default">
					<div class="panel-heading">
						My ads
					</div>
					<div class="panel-body">

						<?php

							if(!empty(getitem('Member_ID', 'item_ID', $user['UserID']))) {
						
								foreach(getitem('Member_ID', 'item_ID', $user['UserID']) as $item) {

									echo '<div class="col-sm-6 col-md-4">';

										echo '<div class="thumbnail item-box-profile">';

											echo '<span class="price-tag">$' . $item['Price'] . '</span>';

											echo '<img class="img-responsive" src="avatar2.png" alt="image" />';

											echo '<div class="caption">';

												echo '<h3> <a href="items.php?itemid=' . $item['item_ID'] . '">' . $item['Name'] . '</a></h3>';

												echo '<p>' . $item['Description'] . '</p>';

											echo '</div>';

										echo '</div>';

									echo '</div>';
								}
							} else{
								echo 'You Have No Item To Show <a href="new-ad"> Add New Item</a>';
							}
						?>	

					</div>
				</div>
			</div>
		</div>

		<div class="comment block">
			<div class="container">
				<div class="panel panel-default">
					<div class="panel-heading">
						My comment
					</div>
					<div class="panel-body">
						<?php 

						$stmt = $con->prepare("SELECT comment FROM comments WHERE User_ID = ?");

						$stmt->execute(array($user['UserID']));
						$comm = $stmt->fetchAll();

						foreach($comm as $com) {

							echo '<div class="col-lg-6 col-sm-12">';
							echo '<textarea class="form-control" readonly>' . $com['comment'] . '</textarea>';
							echo '<textarea class="form-control">Answer</textarea>';
							echo '</div>';

						}

						 ?>
					</div>
				</div>
			</div>
		</div>

		<?php

		} else {

			header('location: login.php');

			exit();

		}
	
	include $tpl . 'footer.php';