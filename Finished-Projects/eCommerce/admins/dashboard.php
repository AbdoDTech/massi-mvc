<?php

ob_start();

session_start();

	if(isset($_SESSION['UserName'])) {

		$pagetitle = "Dashboard";

		include 'init.php';

	    $latestusers = 7;

		$thelatestusers = getLatest('*', 'users', 'UserID', $latestusers);

		$latestitem = 7;

		$thelatestitem = getLatest('*', 'items', 'item_ID', $latestitem);

		$latestcomment = 7; 

		/* Start Dashboard */

		?>

			<div class="container text-center home-stat">
				<h1>Dashboard</h1>
				<div class="row">
					
					<div class="col-md-3">
						<a href="members.php">
							<div class="stat st-memb">
								<i class="fa fa-users fa-3X"></i>
								<div class="inf">
									<h4>Total Members</h4>
									<span><?php echo countMembers('UserID', 'users') ?></span>
								</div>
							</div>
						</a>
					</div>

					<div class="col-md-3">
						<a href="members.php?action=manage&page=pending">
							<div class="stat st-pend">
								<i class="fa fa-user-plus fa-3X"></i>
								<div class="inf">
									<h4>Pendinge Members</h4>
									<span><?php echo checkItems('Regstatus', 'users', 0) ?></span>
								</div>	
							</div>
						</a>
					</div>

					<div class="col-md-3">
						<a href="items.php">
							<div class="stat st-item">
								<i class="fa fa-tag fa-3X"></i>
								<div class="inf">
									<h4>Total Items</h4>
									<span><?php echo countMembers('item_ID', 'items') ?></span>
								</div>	
							</div>
						</a>
					</div>

					<div class="col-md-3">
						<a href="comments.php">
							<div class="stat st-comt">
								<i class="fa fa-comment fa-3X"></i>
								<div class="inf">
									<h4>Total Comments</h4>
									<span><?php echo countMembers('C_ID', 'comments') ?></span>
								</div>	
							</div>
						</a>
					</div>

				</div>
			</div>

			<div class="container latest">
				<div class="row">

					<div class="col-sm-6">
						<div class="panel panel-default">
							<div class="panel-heading">
								<i class="fa fa-users"></i>
								<h4> Latest Registred <?php echo countMembers('UserID', 'users') ?> Users</h4>
								<span class="toggel-info pull-right">
									<i class="fa fa-plus"></i>
								</span>
							</div>
							<div class="panel-body">
								<ul class="list-unstyled latest-us">
									<?php 

										foreach($thelatestusers as $user) {

											echo '<li>' . $user['FullName'] . '<a href="members.php?action=edit&userid=' . $user['UserID'] . '" class="btn btn-success pull-right">Edit</a>';

												if($user['Regstatus'] == 0) {

													echo '<a href="members.php?action=activate&userid=' . $user['UserID'] . '" class="btn btn-primary activate"> Activate</a>';

												}
											echo '</li>';

										}

									?>
								</ul>
							</div>
						</div>
					</div>

					<div class="col-sm-6">
						<div class="panel panel-default">
							<div class="panel-heading">
								<i class="fa fa-tag"></i>
								<h4> Latest <?php echo countMembers('item_ID', 'items') ?> Items</h4>
								<span class="toggel-info pull-right">
									<i class="fa fa-plus"></i>
								</span>
							</div>
							<div class="panel-body">
								<ul class="list-unstyled latest-us">
									<?php 

										foreach($thelatestitem as $item) {

											echo '<li>' . $item['Name'] . '<a href="items.php?action=edit&itemid=' . $item['item_ID'] . '" class="btn btn-success pull-right">Edit</a>';

												if($item['Aprove'] == 0) {

													echo '<a href="items.php?action=aprove&itemid=' . $item['item_ID'] . '" class="btn btn-primary activate"> Activate</a>';

												}

											echo '</li>';

										}

									?>
								</ul>
							</div>
						</div>
					</div>

				</div>

				<div class="row">

					<div class="col-sm-6">
						<div class="panel panel-default">
							<div class="panel-heading">
								<i class="fa fa-comments-o"></i>
								<h4> Latest <?php echo $latestcomment?> comment </h4>
								<span class="toggel-info pull-right">
									<i class="fa fa-plus"></i>
								</span>
							</div>
							<div class="panel-body">
								<?php
								    $stmt = $con->prepare("SELECT comments.*, users.UserName FROM comments
								   		
								    INNER JOIN users ON users.UserID = comments.User_ID

								    WHERE Status = 0

								    LIMIT $latestcomment");

									$stmt->execute();
									$comm = $stmt->fetchAll();

									if(! empty($comm)) {

										foreach ($comm as $com) {
											
											echo '<div class="comment-box">';

												echo '<span>' . $com['UserName'] . '</span>';

												echo '<textarea class="form-control">' . $com['Comment'] . '</textarea>';

												echo '<a href="comments.php?action=edit&commentid=' . $com['C_ID'] . '" class="btn btn-success">Edite</a>
													  <a href="comments.php?action=delete&commentid=' . $com['C_ID'] . '" class="btn btn-danger confirm">Delete </a>';

												if($com['Status'] == 0) {

													echo '<a href="comments.php?action=activate&commentid=' . $com['C_ID'] . '" class="btn btn-primary activate"> Activate</a>';

												}

												echo '<div class="fix"></div>';

											echo '</div>';

											echo '<hr>';

										}

									}

								?>
							</div>
						</div>
					</div>

				</div>
			</div>

		<?php

		/* End Dashboard */

		include $tpl . 'footer.php';

	}  else {

		header('location: index.php');

		exit();

	}

	ob_end_flush();
?>