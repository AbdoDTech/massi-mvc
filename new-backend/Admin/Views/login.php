<?php 

if(isset($_SESSION['admin_log']) && $_SESSION['admin_log'] == TRUE){
	echo '<div class="err-msg">mr ' . $_SESSION['user']['user_name'] . ' you are logged in we will redirect you to home page</div>';
	header('location: index.php');
}else { ?>
	<!-- start login and registration page -->
	<div class="registration-page">
		<!-- page header -->
		<div class="page-header dark-shad">
			<span class="login-form">Login</span>
		</div>
		<!-- include login Form -->	
		<?php include_once 'inc/forms/login-form.php'; ?>
	</div>
<?php } ?>