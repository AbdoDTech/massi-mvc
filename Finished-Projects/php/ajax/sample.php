<!DOCTYPE html>
<html>
<head>
	<title>Sample 1 ajax</title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="css/sample.css">
	<script type="text/javascript" src="js/jquery-3.2.1.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
</head>
<body>

	<div class="container ajax-php">
		<div class="row">
			<div class="col-md-6">
				<form onsubmit="return insertMembinf();" class="form-horizontal">
					<!--start username field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">UserName</label>
						<div class="col-sm-12">
							<input class="form-control" type="text" name="user" id="user">
						</div>
					</div>
					<!--end username field-->

					<!--start password field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Password</label>
						<div class="col-sm-12">
							
							<input class="form-control" type="password" name="pass" id="pass"> 
						</div>
					</div>
					<!--end password field-->

					<!--start email field-->
					<div class="form-group form-group-lg">
						<label class="col-sm-2 control-label">Email</label>
						<div class="col-sm-12">
							<input class="form-control" type="text" name="email" id="email">
						</div>
					</div>
					<!--end email field-->

					<!--start submit field-->
					<div class="form-group">					
						<div class="col-sm-offset-2">
							<button type="submit" name="send" class="btn btn-default">submit</button>
						</div>
					</div>
					<!--end submit field-->

				</form>
			</div>
			<div class="col-md-6">
				<table class="table table-hover">
				  <thead>
				    <tr>
				      <th scope="col">#id</th>
				      <th scope="col">UserName</th>
				      <th scope="col">Password</th>
				      <th scope="col">Email</th>
				      <th scope="col">parrame</th>
				    </tr>
				  </thead>
				  <tbody id="updatme">
				   <?php include 'select.php'; ?>

				  </tbody>
				</table>
			<button onclick="memberInfo();">clickme</button>
			</div>
		</div>
	</div>
<script type="text/javascript" src="js/sample.js"></script>
</body>
</html>