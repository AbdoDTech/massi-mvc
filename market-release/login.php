<?php 
/* include html header and init file */
include_once 'inc/templates/header.php';
if(isset($_SESSION['user']) && $_SESSION['is_logged'] === TRUE){
	echo '<div class="err-msg">mr ' . $_SESSION['user']['last_name'] . ' you are logged in we will redirect you to home page</div>';
	header('location: index.php');
}else { 
	if(isset($_GET['form'])){
		if($_GET['form'] == 'register'){
			$log = '';
			$sign = 'selected';
		}else{
			$log = 'selected';
			$sign = '';
		}
	}else{
		$log = 'selected';
		$sign = '';
	}
?>

<body><!-- ***** Preloader Start ***** -->
	<!-- start login and registration page -->
	<div class="registration-page">
		<!-- page header -->
		<div class="page-header br">
			<span class="<?php echo $log; ?>" data-class="login-side">Connecter</span>
			<span class="<?php echo $sign; ?>" data-class="signup-side">S'inscrire</span>
		</div>
		<!-- include login Form -->	
		<?php include_once 'inc/forms/login-form.php'; ?>
		<!-- include signup Form -->	
		<?php include_once 'inc/forms/signup-form.php'; ?>
	</div>
    <!-- fly message -->
    <div id="fly-msg" class="br-rd"></div>
<?php 
/******* include the footer *******/
include_once 'inc/templates/footer.php'; 
} ?>