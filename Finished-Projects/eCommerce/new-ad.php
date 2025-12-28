<?php

	$pagetitle = "New Item";
		
	include 'init.php';	

	if(isset($_SESSION['User_Name'])) {

		if ($_SERVER['REQUEST_METHOD'] == 'POST') {

				
				$item 	       = filter_var($_POST['name'], FILTER_SANITIZE_STRING);

				$desc          = filter_var($_POST['description'], FILTER_SANITIZE_STRING); 

				$price         = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_FLOAT);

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

				}

			}

		?>

		<h1 class="text-center">Creat New Item</h1>

		<div class="create-ad block">
			<div class="container">
				<div class="panel panel-default">
					<div class="panel-heading">
						Creat New Item
					</div>
					<div class="panel-body">
						<div class="row">
							<div class="col-md-8 ">
								
								<form class="form-horizontal" action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
									<!--start Name field-->
									<input type="hidden" name="member" value="<?php echo $_SESSION['UserID'] ?>">
									<div class="form-group form-group-lg">
										<label class="col-sm-2 control-label">Item Name</label>
										<div class="col-sm-10 col-md-9">
											<input class="form-control live" pattern=".{4,}" data-class=".live-title" type="text" name="name" placeholder='Item Name' required="required">
										</div>
									</div>
									<!--end Name field-->

									<!--start Description field-->
									<div class="form-group form-group-lg">
										<label class="col-sm-2 control-label">Description</label>
										<div class="col-sm-10 col-md-9">
											
											<input class="form-control live" data-class=".live-descr" type="text" name="description" placeholder='Describe Your Item' required="required"> 
										</div>
									</div>
									<!--end Description field-->

									<!--start Price field-->
									<div class="form-group form-group-lg">
										<label class="col-sm-2 control-label">Price</label>
										<div class="col-sm-10 col-md-9">
											<input class="form-control live" data-class=".live-pri" type="text" name="price" placeholder='Item Price' required="required">
										</div>
									</div>
									<!--end Price field-->

									<!--start Country field-->
									<div class="form-group form-group-lg">
										<label class="col-sm-2 control-label">Country</label>
										<div class="col-sm-10 col-md-9">
											<select name="country"  required="required">
												<option value="">....</option>
											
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
										<div class="col-sm-10 col-md-9">
											<select name="state"  required="required">
												<option value="">....</option>
												<option value="1">New</option>
												<option value="2">Like New</option>
												<option value="3">Used</option>
												<option value="4">Old</option>
											</select>
										</div>
									</div>
									<!--end Status field-->

									<!--start categories field-->
									<div class="form-group form-group-lg">
										<label class="col-sm-2 control-label">categories</label>
										<div class="col-sm-10 col-md-9">
											<select name="categories">
												<option value=""  required="required">....</option>

											<?php

												foreach (getAll('Categories') as $cat) {
													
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
											<input class="btn btn-danger btn-lg" type="submit" name="submit" value="Create Item">
										</div>
									</div>
									<!--end submit field-->

								</form>
			
							</div>
							<div class="col-md-4">
								<div class="thumbnail item-box live-view">

									<span class="price-tag">$
										<span class="live-pri"></span>
									</span>

									<img class="img-responsive" src="avatar2.png" alt="image" />

									<div class="caption">

										<h3 class="live-title">Title</h3>

										<p class="live-descr">Description</p>

									</div>

								</div>
							</div>
							
						</div>
						<div class="errors text-center pull-left">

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
				</div>
			</div>
		</div>

		<?php

		} else {

			header('location: login.php');

			exit();

		}
	
	include $tpl . 'footer.php';