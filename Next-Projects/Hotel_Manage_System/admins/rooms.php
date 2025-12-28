<?php

session_start();

if(isset($_SESSION['user'])) {

	include 'init.php';

	$value = isset($_GET['where']) ? $_GET['where'] : null;

	$type = isset($_GET['type']) ? $_GET['type'] : null;

	if(!empty($value) && !empty($type)) {

		$condition = 'WHERE Status = ? AND Room_Categorie = ?';
	
	} elseif(empty($value) && !empty($type)) {

		$condition = 'WHERE Room_Categorie = ?';

		$value = $type;

	} elseif(!empty($value) && empty($type)) {

		$condition = 'WHERE Status = ?';

	} elseif(empty($value) && empty($type)) {

		$condition = '';

	}	

	$rows = getRooms($condition, $value);

	?>

	<div class="rooms-manage">
	

		<div class="row">
			<div class="col-md-3">
				<div class="btn-group-vertical" role="group" aria-label="...">
					<a href="<?php echo $_SERVER['PHP_SELF']?>" type="button" class="btn btn-default">All</a>
					<a href="<?php echo $_SERVER['PHP_SELF']?>?where=1" type="button" class="btn btn-default">Avilable Rooms</a>
  					<a href="<?php echo $_SERVER['PHP_SELF']?>?where=2" type="button" class="btn btn-default">Occuped Rooms</a>
  					<a href="<?php echo $_SERVER['PHP_SELF']?>?where=3" type="button" class="btn btn-default">Setting Rooms</a>
  					<a href="#" type="button" class="btn btn-default">Room Type</a>
  					<a href="<?php echo $_SERVER['PHP_SELF']?>?type=Single" type="button" class="btn btn-default">Single Rooms</a>
  					<a href="<?php echo $_SERVER['PHP_SELF']?>?type=Double" type="button" class="btn btn-default">Double Rooms</a>
  					<a href="<?php echo $_SERVER['PHP_SELF']?>?type=Triple" type="button" class="btn btn-default">Triple Rooms</a>
  					<a href="<?php echo $_SERVER['PHP_SELF']?>?type=Quad" type="button" class="btn btn-default">Quad Rooms</a>
  					<a href="<?php echo $_SERVER['PHP_SELF']?>?type=King" type="button" class="btn btn-default">King Rooms</a>
  					<a href="<?php echo $_SERVER['PHP_SELF']?>?type=Staudio" type="button" class="btn btn-default">Staudio Rooms</a>
				</div>
			</div>
			<div class="col-md-9">

				<div class="row">
					<?php  

					foreach($rows as $row) {

						echo '<div class="col-md-3">';

							echo '<div class="room">';

								echo '<a href="room.php?roomid=' . $row['Room_ID'] . '">';

									echo '<h3 class="';

									if($row['Status'] == 1) {echo 'green';} elseif($row['Status'] == 2) {echo 'red';} elseif($row['Status'] == 3) {echo 'blue';}

									echo '">' . $row['Room_Name'] . '</h3>';

									echo '<p class="cat">Type: ' . $row['Room_Categorie'] . '</p>';

									echo '<p class="price">Price: $' . $row['Price'] . '</p>';

									if($row['Status'] == 1) {

										echo '<a class="btn btn-primary right-block" href="bookmarck.php?roomid=' . $row['Room_ID'] . '">Bockmark</a>';
									}

								echo '</a>';

							echo '</div>';

						echo '</div>';

					}
					?>
				</div>
			</div>
		</div>
	</div>
	<?php
}

	include $tem . 'footer.php';