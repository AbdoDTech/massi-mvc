<?php 

/*===========================
========items PAGE========
===========================*/

ob_start();

session_start();

$pagetitle = 'Items';

if(isset($_SESSION['UserName'])) {

	include 'init.php';

	$do = isset($_GET['action']) ? $_GET['action'] : 'manage';

	if($do == 'manage'){ 

			$stmt = $con->prepare("SELECT items.*, categories.Name AS cat_name, users.UserName FROM items
		  
								   INNER JOIN categories ON categories.ID = items.Cat_ID
								   		
								   INNER JOIN users ON users.UserID = items.Member_ID");
								   		
			$stmt->execute();
			$items = $stmt->fetchAll();

			?>
			<h1 class="text-center">Manage Items</h1>
			<div class="container">
			<div class="table-responsive">
				<table class="main-table table text-center table-bordered">
					<tr>
						<td>#ID</td>
						<td>ITEM</td>
						<td>Description</td>
						<td>PRICE</td>
						<td>Countrie</td>
						<td>Categorie</td>
						<td>UserName</td>
						<td>Status</td>
						<td>Rating</td>
						<td>Date</td>
						<td>Edit/Delete</td>						
					</tr>

					<?php

						foreach ($items as $item) {
							
							echo '<tr id="thisisme">';
								echo '<td>' . $item['item_ID'] . '</td>';
								echo '<td>' . $item['Name'] . '</td>';
								echo '<td>' . $item['Description'] . '</td>';
								echo '<td>$' . $item['Price'] . '</td>';
								echo '<td>' . $item['Country_Made'] . '</td>';
								echo '<td>' . $item['cat_name'] . '</td>';
								echo '<td>' . $item['UserName'] . '</td>';
								echo '<td>' . $item['Status'] . '</td>';
								echo '<td>' . $item['Rating'] . '</td>';
								echo '<td>' . $item['Create_Date'] . '</td>';
								echo '<td>
									<a href="items.php?action=edit&itemid=' . $item['item_ID'] . '" class="btn btn-success">Edite</a>
									<button class="btn btn-danger confirm" onclick="return dleteThis(' . $item['item_ID'] . ');">Delete </button>';

									if($item['Aprove'] == 0) { ?>

									<button class="btn btn-primary" onclick="return activeThis(<?php echo $item['item_ID']?>, 'items');">Activat </button>

									<?php }

								echo '</td>';
							echo '</tr>';

						}

					?>
					
				</table>
			</div>

			<a href="items.php?action=add" class="btn btn-primary"><i class="fa fa-plus"></i> Add New Item</a>
			</div>

		<?php

		}elseif($do == 'add'){ ?>

		<h1 class="text-center">Add New Item</h1>

			<div class="container">
				<form class="form-horizontal" action="?action=insert" method="POST">
					<!--start Name field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Item Name</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="text" name="name" placeholder='Item Name' required="required">
						</div>
					</div>
					<!--end Name field-->

					<!--start Description field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Description</label>
						<div class="col-sm-10 col-md-4">
							
							<input class="form-control" type="text" name="description" placeholder='Describe Your Item' required="required"> 
						</div>
					</div>
					<!--end Description field-->

					<!--start Price field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Price</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="text" name="price" placeholder='Item Price' required="required">
						</div>
					</div>
					<!--end Price field-->

					<!--start Country field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Country</label>
						<div class="col-sm-10 col-md-4">
							<select name="country">
								<option value="0">....</option>
							
								<?php

									$countries = array("Afghanistan", "Albania", "Algeria", "American Samoa", "Andorra", "Angola", "Anguilla", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Aruba", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegowina", "Botswana", "Bouvet Island", "Brazil", "British Indian Ocean Territory", "Brunei Darussalam", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Cayman Islands", "Central African Republic", "Chad", "Chile", "China", "Christmas Island", "Cocos (Keeling) Islands", "Colombia", "Comoros", "Congo", "Congo, the Democratic Republic of the", "Cook Islands", "Costa Rica", "Cote d'Ivoire", "Croatia (Hrvatska)", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Falkland Islands (Malvinas)", "Faroe Islands", "Fiji", "Finland", "France", "France Metropolitan", "French Guiana", "French Polynesia", "French Southern Territories", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Gibraltar", "Greece", "Greenland", "Grenada", "Guadeloupe", "Guam", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Heard and Mc Donald Islands", "Holy See (Vatican City State)", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran (Islamic Republic of)", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, Democratic People's Republic of", "Korea, Republic of", "Kuwait", "Kyrgyzstan", "Lao, People's Democratic Republic", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libyan Arab Jamahiriya", "Liechtenstein", "Lithuania", "Luxembourg", "Macau", "Macedonia, The Former Yugoslav Republic of", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Martinique", "Mauritania", "Mauritius", "Mayotte", "Mexico", "Micronesia, Federated States of", "Moldova, Republic of", "Monaco", "Mongolia", "Montserrat", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "Netherlands Antilles", "New Caledonia", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Niue", "Norfolk Island", "Northern Mariana Islands", "Norway", "Oman", "Pakistan", "Palau", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Pitcairn", "Poland", "Portugal", "Puerto Rico", "Qatar", "Reunion", "Romania", "Russian Federation", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Seychelles", "Sierra Leone", "Singapore", "Slovakia (Slovak Republic)", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Georgia and the South Sandwich Islands", "Spain", "Sri Lanka", "St. Helena", "St. Pierre and Miquelon", "Sudan", "Suriname", "Svalbard and Jan Mayen Islands", "Swaziland", "Sweden", "Switzerland", "Syrian Arab Republic", "Taiwan, Province of China", "Tajikistan", "Tanzania, United Republic of", "Thailand", "Togo", "Tokelau", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Turks and Caicos Islands", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "United States Minor Outlying Islands", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Virgin Islands (British)", "Virgin Islands (U.S.)", "Wallis and Futuna Islands", "Western Sahara", "Yemen", "Yugoslavia", "Zambia", "Zimbabwe");

										foreach ($countries as $countrie) {
											
											echo '<option value="' . $countrie . '">' . $countrie . '</option> ';

										}

								?>


							</select>
						</div>
					</div>
					<!--end Country field-->

					<!--start Status field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Status</label>
						<div class="col-sm-10 col-md-4">
							<select name="state">
								<option value="0">....</option>
								<option value="1">New</option>
								<option value="2">Like New</option>
								<option value="3">Used</option>
								<option value="4">Old</option>
							</select>
						</div>
					</div>
					<!--end Status field-->

					<!--start members field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Members</label>
						<div class="col-sm-10 col-md-4">
							<select name="member">
								<option value="0">....</option>

							<?php

								$stmt = $con->prepare("SELECT * FROM users");
								$stmt->execute();
								$users = $stmt->fetchAll();

								foreach ($users as $user) {
									
								echo '<option value="' . $user['UserID'] . '">' . $user['UserName'] . '</option> ';
								
								}

							?>

							</select>
						</div>
					</div>
					<!--end members field-->

					<!--start categories field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">categories</label>
						<div class="col-sm-10 col-md-4">
							<select name="categories">
								<option value="0">....</option>

							<?php

								$stmt = $con->prepare("SELECT * FROM Categories");
								$stmt->execute();
								$cats = $stmt->fetchAll();

								foreach ($cats as $cat) {
									
								echo '<option value="' . $cat['ID'] . '">' . $cat['Name'] . '</option> ';
								
								}

							?>

							</select>
						</div>
					</div>
					<!--end categories field-->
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
				
				echo '<h1 class="text-center">Your Item Created </h1>';
				
				$item 	       = $_POST['name'];

				$desc          = $_POST['description']; 

				$price         = $_POST['price'];

				$country       = $_POST['country'];

				$stat          = $_POST['state'];

				$member    	   = $_POST['member'];

				$categories    = $_POST['categories'];
				
				
				$formerrors = array();
							

				if(empty($item)) {

					$formerrors[] = 'item Name Cant Be Empty';

				}

				if(empty($desc)) {

					$formerrors[] = 'Description Cant Be Empty';

				}

				if(empty($price)) {

					$formerrors[] = 'Price Cant Be Empty';

				}

				if($stat == "0") {

					$formerrors[] = 'Status Cant Be Empty';

				}

				if($member == "0") {

					$formerrors[] = 'member Cant Be Empty';

				}

				if($categories == "0") {

					$formerrors[] = 'categorie Cant Be Empty';

				}

				foreach($formerrors as $error){

					echo "<div class='text-center alert alert-danger'>" . $error . "</div>";

				}

				if(empty($formerrors)) {
					

						$stmt = $con->prepare( "INSERT INTO
													 items(
													 Name, 
													 Description, 
													 Price,
													 Country_Made, 
													 Status, 
													 Member_ID,
													 Cat_ID, 
													 Create_Date) 
													 VALUES(
													 :zname, 
													 :zdesc, 
													 :zprice, 					
													 :zcountry, 
													 :zstatus,
													 :zmember,
													 :zcat, 
													 now())" );

						$stmt->execute(array('zname' => $item, 'zdesc' => $desc, 'zprice' => $price, 'zcountry' => $country, 'zstatus' => $stat, 'zmember' => $member, 'zcat' => $categories));

						$theMsg = "<div class='text-center alert alert-success'>" . $stmt->rowCount() . "Almost Done </div>";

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

			$itemid = isset($_GET['itemid']) && is_numeric($_GET['itemid']) ? intval($_GET['itemid']) : 0;

			$stmt = $con->prepare("SELECT * FROM items WHERE item_ID = ? LIMIT 1 ");
			$stmt->execute(array($itemid ));
			$row = $stmt->fetch();
			$count = $stmt->rowCount();

			if($count > 0) { ?>
			 
			<h1 class="text-center">Edite Your item</h1>

			<div class="container">
				<form class="form-horizontal" action="?action=update" method="POST">
					<!--start Name field-->
					<input type="hidden" name="itemid" value="<?php echo $itemid ?>">
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Item Name</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="text" name="name" value="<?php echo $row['Name']?>" required="required">
						</div>
					</div>
					<!--end Name field-->

					<!--start Description field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Description</label>
						<div class="col-sm-10 col-md-4">
							
							<input class="form-control" type="text" name="description" value="<?php echo $row['Description']?>" required="required"> 
						</div>
					</div>
					<!--end Description field-->

					<!--start Price field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Price</label>
						<div class="col-sm-10 col-md-4">
							<input class="form-control" type="text" name="price" value="<?php echo $row['Price']?>" placeholder='Item Price' required="required">
						</div>
					</div>
					<!--end Price field-->

					<!--start Country field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Country</label>
						<div class="col-sm-10 col-md-4">
							<select name="country">
								<option value="<?php echo $row['Country_Made']?>"><?php echo $row['Country_Made']?></option>
							
								<?php

									$countries = array("Afghanistan", "Albania", "Algeria", "American Samoa", "Andorra", "Angola", "Anguilla", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Aruba", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegowina", "Botswana", "Bouvet Island", "Brazil", "British Indian Ocean Territory", "Brunei Darussalam", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Cayman Islands", "Central African Republic", "Chad", "Chile", "China", "Christmas Island", "Cocos (Keeling) Islands", "Colombia", "Comoros", "Congo", "Congo, the Democratic Republic of the", "Cook Islands", "Costa Rica", "Cote d'Ivoire", "Croatia (Hrvatska)", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Falkland Islands (Malvinas)", "Faroe Islands", "Fiji", "Finland", "France", "France Metropolitan", "French Guiana", "French Polynesia", "French Southern Territories", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Gibraltar", "Greece", "Greenland", "Grenada", "Guadeloupe", "Guam", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Heard and Mc Donald Islands", "Holy See (Vatican City State)", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran (Islamic Republic of)", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, Democratic People's Republic of", "Korea, Republic of", "Kuwait", "Kyrgyzstan", "Lao, People's Democratic Republic", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libyan Arab Jamahiriya", "Liechtenstein", "Lithuania", "Luxembourg", "Macau", "Macedonia, The Former Yugoslav Republic of", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Martinique", "Mauritania", "Mauritius", "Mayotte", "Mexico", "Micronesia, Federated States of", "Moldova, Republic of", "Monaco", "Mongolia", "Montserrat", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "Netherlands Antilles", "New Caledonia", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Niue", "Norfolk Island", "Northern Mariana Islands", "Norway", "Oman", "Pakistan", "Palau", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Pitcairn", "Poland", "Portugal", "Puerto Rico", "Qatar", "Reunion", "Romania", "Russian Federation", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Seychelles", "Sierra Leone", "Singapore", "Slovakia (Slovak Republic)", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Georgia and the South Sandwich Islands", "Spain", "Sri Lanka", "St. Helena", "St. Pierre and Miquelon", "Sudan", "Suriname", "Svalbard and Jan Mayen Islands", "Swaziland", "Sweden", "Switzerland", "Syrian Arab Republic", "Taiwan, Province of China", "Tajikistan", "Tanzania, United Republic of", "Thailand", "Togo", "Tokelau", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Turks and Caicos Islands", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "United States Minor Outlying Islands", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Virgin Islands (British)", "Virgin Islands (U.S.)", "Wallis and Futuna Islands", "Western Sahara", "Yemen", "Yugoslavia", "Zambia", "Zimbabwe");

										foreach ($countries as $countrie) {
											
											echo '<option value="' . $countrie . '">' . $countrie . '</option> ';

										}

								?>


							</select>
						</div>
					</div>
					<!--end Country field-->

					<!--start Status field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Status</label>
						<div class="col-sm-10 col-md-4">
							<select name="state">
								<option value="0">....</option>
								<option value="1" <?php if ($row['Status'] == 1) { echo 'selected';} ?>>New</option>
								<option value="2" <?php if ($row['Status'] == 2) { echo 'selected';} ?>>Like New</option>
								<option value="3" <?php if ($row['Status'] == 3) { echo 'selected';} ?>>Used</option>
								<option value="4" <?php if ($row['Status'] == 4) { echo 'selected';} ?>>Old</option>
							</select>
						</div>
					</div>
					<!--end Status field-->

					<!--start members field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Members</label>
						<div class="col-sm-10 col-md-4">
							<select name="member">
								<option value="0">.....</option>

							<?php

								$stmt = $con->prepare("SELECT * FROM users");
								$stmt->execute();
								$users = $stmt->fetchAll();

								foreach ($users as $user) {
									
								echo '<option value="' . $user['UserID'] . '"'; 
								if ($row['Member_ID'] == $user['UserID']) { echo 'selected';} 
								echo '>' . $user['UserName'] . '</option> ';
								
								}

							?>

							</select>
						</div>
					</div>
					<!--end members field-->

					<!--start categories field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">categories</label>
						<div class="col-sm-10 col-md-4">
							<select name="categories">
								<option value="0">....</option>

							<?php

								$stmt = $con->prepare("SELECT * FROM Categories");
								$stmt->execute();
								$cats = $stmt->fetchAll();

								foreach ($cats as $cat) {
									
								echo '<option value="' . $cat['ID'] . '"'; 
								if ($row['Cat_ID'] == $cat['ID']) { echo 'selected';} 
								echo '>' . $cat['Name'] . '</option> ';
								
								}

							?>

							</select>
						</div>
					</div>
					<!--end categories field-->
					<!--start submit field-->
					<div class="form-group">					
						<div class="col-md-4 col-sm-offset-2">
							<input class="btn btn-danger btn-lg" type="submit" name="submit" value="Save Changes">
						</div>
					</div>
					<!--end submit field-->

				</form>

				<?php

				$stmt = $con->prepare("SELECT comments.*, users.UserName FROM comments
								   		
								   INNER JOIN users ON users.UserID = comments.User_ID

								   WHERE Item_ID= ?");

				$stmt->execute(array($itemid ));
				$comm = $stmt->fetchAll();

				if(! empty($comm)) {

				?>
					<h1 class="text-center">Manage [ <?php echo $row['Name']?> ] Comments</h1>
					
					<div class="table-responsive">
						<table class="main-table table text-center table-bordered">
							<tr>
								<td>#ID</td>
								<td>Comment</td>
								<td>User Name</td>
								<td>Add Date</td>
								<td>Control</td>						
							</tr>

							<?php

								foreach ($comm as $com) {
									
									echo '<tr>';
										echo '<td>' . $com['C_ID'] . '</td>';
										echo '<td>' . $com['Comment'] . '</td>';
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
				<?php } ?>
			</div>
			

			<?php }else{
			
				echo 'thers no user';
			
			}

			echo "</div>";
			
	}elseif($do == 'update'){

		echo "<div class='container'>";

			echo '<h1 class="text-center">Update Info</h1>';

			if($_SERVER['REQUEST_METHOD'] == 'POST') {

				$itemid 	       = $_POST['itemid'];

				$item 	       = $_POST['name'];

				$desc          = $_POST['description']; 

				$price         = $_POST['price'];

				$country       = $_POST['country'];

				$stat          = $_POST['state'];

				$member    	   = $_POST['member'];

				$categories    = $_POST['categories'];
				
				$formerrors = array();
							
				if(empty($item)) {

					$formerrors[] = 'item Name Cant Be Empty';

				}

				if(empty($desc)) {

					$formerrors[] = 'Description Cant Be Empty';

				}

				if(empty($price)) {

					$formerrors[] = 'Price Cant Be Empty';

				}

				if($stat == "0") {

					$formerrors[] = 'Status Cant Be Empty';

				}

				if($member == "0") {

					$formerrors[] = 'member Cant Be Empty';

				}

				if($categories == "0") {

					$formerrors[] = 'categorie Cant Be Empty';

				}

				foreach($formerrors as $error){

					echo "<div class='text-center alert alert-danger'>" . $error . "</div>";

				}

				if(empty($formerrors)) {

						$stmt = $con->prepare("UPDATE items SET Name = ?, Description = ?, Price = ?, Country_Made = ?, Status = ?, Member_ID = ?, Cat_ID = ? WHERE item_ID = ?");
						$stmt->execute(array($item, $desc, $price, $country, $stat, $member, $categories, $itemid));

						$theMsg = "<p class='text-center alert alert-success'>Item Info Updated Successfuly</p>";
				
						redrictHome($theMsg, 'back');

				}

			}else {

				echo 'sorry you cant browse this page derectly';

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