<?php 

/**===========================
=======Categories Page========
===========================**/

ob_start();

session_start();

$pagetitle = 'Categories';

if(isset($_SESSION['UserName'])) {

	include 'init.php';

	$do = isset($_GET['action']) ? $_GET['action'] : 'manage';

	if($do == 'manage'){

		$sort = 'ASC';

		$sort_array = array('ASC', 'DESC');

		if(isset($_GET['sort']) && in_array($_GET['sort'], $sort_array)) {

			$sort = $_GET['sort'];

		}

		$cats = getLatest('*', 'categories', 'Ordering', $limit = 7, $sort);  ?>

		<h1 class="text-center">Manage Categories</h1>

		<div class="container categories">
			<div class="panel panel-default">
				<div class="panel-heading">Manage Categories

					<div class="ordering pull-right">Ordering: 
						<a class="<?php if($sort == 'ASC') {echo 'active';} ?>" href="?sort=ASC">ASC</a>
						<a class="<?php if($sort == 'DESC') {echo 'active';} ?>" href="?sort=DESC">DESC</a>
					</div>

				</div>
				<div class="panel-body">
					
					<?php

						foreach($cats as $cat) {
							echo "<div class='cats'>";

								echo "<div class='hidden-butons'>";
									echo "<a href='categories.php?action=edit&catid=" . $cat['ID'] . "' class='btn btn-xs btn-primary'>Edit</a>";
									echo "<a href='categories.php?action=delete&catid=" . $cat['ID'] . "' class='confirm btn btn-xs btn-danger'>Delete</a>";
								echo "</div>";

								echo "<h4>" . $cat['Name'] . "</h4>";

								echo "<p>"; 
								if($cat['Description'] == "") { echo 'No Description';} 
								else {echo $cat['Description'];} echo"<p>";

								echo "<span>"; 
								if($cat['Visibility'] == 0) {echo $cat['Name'] . ' Is Visible';} 
								else{echo $cat['Name'] . ' Is Not Visible';} echo "</span>";

								echo "<span>"; 
								if($cat['Allow_Comment'] == 0) {echo "Comment Is Allowed";} 
								else{echo "Comment Not Allowed";} echo "</span>";

								echo "<span>"; 
								if($cat['Allow_Ads'] == 0) {echo "Ads Is Allowed";} 
								else {echo "Ads Is Not Allowed";} echo "</span>";
		
							echo "</div>";
							echo "<hr/>";
						}

					?>

				</div>
			</div>
			<a href="categories.php?action=add" class="ad-cag btn btn-primary pull-right">Add New Categorie</a>
		</div>

		<?php

	}elseif($do == 'add'){ ?>

		<h1 class="text-center">Add New Cat</h1>

			<div class="container">
				<form class="form-horizontal" action="?action=insert" method="POST">
					<!--start Name field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Name</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="text" name="name" required='required' placeholder='Name'>
						</div>
					</div>
					<!--end Name field-->

					<!--start Description field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Description</label>
						<div class="col-sm-10 col-md-4">
							
							<input class="form-control" type="text" name="description" placeholder='Describe'> 
						</div>
					</div>
					<!--end Description field-->

					<!--start Ordering field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Ordering</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="text" name="ordering" placeholder='ordering'>
						</div>
					</div>
					<!--end Ordering field-->


					<!--start parent field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">parent ?</label>
						<div class="col-sm-10 col-md-4">
							<select name="parent" required="required">
								<option value="0">None</option>
								<?php

									$stmt = $con->prepare("SELECT * FROM categories WHERE parent = 0");

									$stmt->execute(array($itemid ));

									$rows = $stmt->fetchAll();

									foreach($rows as $row) {

										echo '<option value="' . $row["ID"] . '">' . $row["Name"] . '</option>';

									} 

								?>
							</select>
						</div>
					</div>
					<!--end parent field-->

					<!--start Visibility field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Visibility</label>
						<div class="col-sm-10 col-md-4">
							<div>
								<input id="vis-yes" type="radio" name="visibility" value="0" checked/>
								<label for="vis-yes">Yes</label>
							</div>
							<div>
								<input id="vis-no" type="radio" name="visibility" value="1"/>
								<label for="vis-no">No</label>
							</div>
						</div>
					</div>
					<!--end Visibility field-->

					<!--start Comment field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Allow Comment</label>
						<div class="col-sm-10 col-md-4">
							<div>
								<input id="com-yes" type="radio" name="comment" value="0" checked/>
								<label for="com-yes">Yes</label>
							</div>
							<div>
								<input id="com-no" type="radio" name="comment" value="1"/>
								<label for="com-no">No</label>
							</div>
						</div>
					</div>
					<!--end Comment field-->

					<!--start Ads field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Allow Ads</label>
						<div class="col-sm-10 col-md-4">
							<div>
								<input id="Ads-yes" type="radio" name="ads" value="0" checked/>
								<label for="Ads-yes">Yes</label>
							</div>
							<div>
								<input id="Ads-no" type="radio" name="ads" value="1"/>
								<label for="Ads-no">No</label>
							</div>
						</div>
					</div>
					<!--end Ads field-->					

					<!--start submit field-->
					<div class="form-group">					
						<div class="col-md-4 col-sm-offset-2">
							<input class="btn btn-danger btn-lg" type="submit" name="submit" value="Create Categorie">
						</div>
					</div>
					<!--end submit field-->

				</form>
			</div>

		<?php

	}elseif($do == 'insert'){

		if ($_SERVER['REQUEST_METHOD'] == 'POST') {

			echo '<div class="container">';
			
			echo '<h1 class="text-center">Inser Categorie </h1>';
			
			$name 		   = $_POST['name'];

			$description   = $_POST['description'];

			$parent		   = $_POST['parent'];			 

			$ordering  		= $_POST['ordering'];

			$visibility   	= $_POST['visibility'];

			$comment   		= $_POST['comment'];

			$ads   			= $_POST['ads'];
			
			$Check = checkItems("name", "categories", $name);

			if($Check == 1) {

				$theMsg = "<div class='text-center alert alert-danger'>sorry this Name Has Ben Taken </div>";

				redrictHome($theMsg, 'back');

			} else {

				$stmt = $con->prepare( "INSERT INTO categories(Name, Description, parent, Ordering, Visibility, Allow_Comment, Allow_Ads) 
										VALUES(:zname, :zdesc, :zparent, :zord, :zvis, :zcom, :zads)" );
				$stmt->execute(array(

						'zname' 	=> $name, 
						'zdesc' 	=> $description,
						'zparent'   => $parent,
						'zord'  	=> $ordering, 
						'zvis'  	=> $visibility, 
						'zcom'  	=> $comment, 
						'zads'  	=> $ads

					));

				$theMsg = "<div class='text-center alert alert-success'> categorie created </div>";

				redrictHome($theMsg, 'back');

			}

			echo '</div>';

		}else {

			$theMsg = "<div class='text-center alert alert-danger'>sorry you cant browse this page derectly</div>";

			echo "<div class='container'>";

			redrictHome($theMsg);

			echo "</div>";
		}

	}elseif($do == 'edit'){

		$catid = isset($_GET['catid']) && is_numeric($_GET['catid']) ? intval($_GET['catid']) : 0;


		$stmt = $con->prepare("SELECT * FROM categories WHERE ID = ?");
		$stmt->execute(array($catid ));
		$cat = $stmt->fetch();
		$count = $stmt->rowCount();

		if($count > 0) { ?>
		 
			<h1 class="text-center">Edit Categorie</h1>

			<div class="container">
				<form class="form-horizontal" action="?action=update" method="POST">
					<!--start Name field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Name</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="text" name="name" value="<?php echo $cat['Name']?>">
							<input type="hidden" name="catid" value="<?php echo $catid ?>">
						</div>
					</div>
					<!--end Name field-->

					<!--start Description field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Description</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="text" name="description" value="<?php echo $cat['Description']?>"> 
						</div>
					</div>
					<!--end Description field-->

					<!--start Ordering field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Ordering</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="text" name="ordering" value="<?php echo $cat['Ordering']?>">
						</div>
					</div>
					<!--end Ordering field-->

					<!--start Visibility field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Visibility</label>
						<div class="col-sm-10 col-md-4">
							<div>
								<input id="vis-yes" type="radio" name="visibility" value="0" <?php if($cat['Visibility'] == 0) echo 'checked'; ?>/>
								<label for="vis-yes">Yes</label>
							</div>
							<div>
								<input id="vis-no" type="radio" name="visibility" value="1" <?php if($cat['Visibility'] == 1) echo 'checked'; ?>/>
								<label for="vis-no">No</label>
							</div>
						</div>
					</div>
					<!--end Visibility field-->

					<!--start Comment field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Allow Comment</label>
						<div class="col-sm-10 col-md-4">
							<div>
								<input id="com-yes" type="radio" name="comment" value="0" <?php if($cat['Allow_Comment'] == 0) echo 'checked'; ?>/>
								<label for="com-yes">Yes</label>
							</div>
							<div>
								<input id="com-no" type="radio" name="comment" value="1" <?php if($cat['Allow_Comment'] == 1) echo 'checked'; ?>/>
								<label for="com-no">No</label>
							</div>
						</div>
					</div>
					<!--end Comment field-->

					<!--start Ads field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Allow Ads</label>
						<div class="col-sm-10 col-md-4">
							<div>
								<input id="Ads-yes" type="radio" name="ads" value="0" <?php if($cat['Allow_Ads'] == 0) echo 'checked'; ?>/>
								<label for="Ads-yes">Yes</label>
							</div>
							<div>
								<input id="Ads-no" type="radio" name="ads" value="1" <?php if($cat['Allow_Ads'] == 1) echo 'checked'; ?>/>
								<label for="Ads-no">No</label>
							</div>
						</div>
					</div>
					<!--end Ads field-->					

					<!--start submit field-->
					<div class="form-group">					
						<div class="col-md-4 col-sm-offset-2">
							<input class="btn btn-danger btn-lg" type="submit" name="submit" value="Edit Categorie">
						</div>
					</div>
					<!--end submit field-->

				</form>
			</div>
		
			<?php
		
		}else{
		
			$theMsg = "<div class='text-center alert alert-danger'> ther is no user </div>";

			redrictHome($theMsg, 'back');
		
		}

	}elseif($do == 'update'){

		echo "<div class='container'>";

			echo '<h1 class="text-center">Update Categorie</h1>';

			if($_SERVER['REQUEST_METHOD'] == 'POST') {

				$id 		    = $_POST['catid'];

				$name 		    = $_POST['name'];

				$description    = $_POST['description']; 

				$ordering  		= $_POST['ordering'];

				$visibility   	= $_POST['visibility'];

				$comment   		= $_POST['comment'];

				$ads   			= $_POST['ads'];

			
				$stmt = $con->prepare("UPDATE categories SET Name = ?, Description = ?, Ordering = ?, Visibility = ?, Allow_Comment = ?, Allow_Ads = ? WHERE ID = ?");
				$stmt->execute(array($name, $description, $ordering, $visibility, $comment, $ads, $id));

				$theMsg = "<p class='text-center alert alert-success'>youre Categorie Updated Successfuly</p>";
		
				redrictHome($theMsg, 'back');
				
			}else {

				echo 'sorry you cant browse this page derectly';

			}

			echo "</div>";

	}elseif($do == 'delete'){

		echo "<div class='container'>";

			echo "<h1 class='text-center'>Member Delete </h1>";

				$catid = isset($_GET['catid']) && is_numeric($_GET['catid']) ? intval($_GET['catid']) : 0;

				$chek = checkItems('ID', 'categories', $catid);

				if($chek > 0) {

					$stmt = $con->prepare("DELETE FROM categories WHERE ID = :zuser");
					$stmt->bindParam("zuser", $catid); 
					$stmt->execute();

					$theMsg = "<p class='text-center alert alert-success'>Categorie Deleted</p>";

					redrictHome($theMsg, 'back');					

				} else{

					$theMsg = '<div class="alert alert-danger">You Already Delete This Categorie </div>';

					redrictHome($theMsg, 'back');
				}

		echo "</div>";

	}

	include $tpl . 'footer.php';

}  else {

		header('location: index.php');

		exit();
}

	ob_end_flush();
?>
