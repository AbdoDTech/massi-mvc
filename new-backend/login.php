<?php 
/* include html header and init file */
include_once 'inc/templates/header.php';
if(isset($_SESSION['user']) && $_SESSION['is_logged'] === TRUE){
	echo '<div class="err-msg">mr ' . $_SESSION['user']['last_name'] . ' you are logged in we will redirect you to home page</div>';
	header('location: index.php');
}else { 
	if(isset($_GET['form']) && $_GET['form'] === 'signup'){
		$login = 'not-selected';
		$signup = '';
		$signFocus = 'autofocus="autofocus"';
		$loginFocus = '';
	}else {
		$signup = 'not-selected';
		$login = '';
		$loginFocus = 'autofocus="autofocus"';
		$signFocus = '';
	}
?>

<body><!-- ***** Preloader Start ***** -->
	<!-- include login Form -->	
	<?php include_once 'inc/templates/uperbar.php'; ?>
	<!-- start login and registration page -->
	<div class="authenticaion-panel">
		<!-- include login Form -->	
		<form class="login info-form br-3 br-rd <?php echo $login; ?> authen">
			<input type="hidden" name="log-in" value="log-in">
		    <div class="inpt-area">
		        <i class="fa fa-phone fa-lg inpt-i"></i>
		        <input type="tel" class="inpt" name="phone" required="required" placeholder="Numero Telephon" <?php echo $loginFocus; ?>>
		    </div>
		    <div class="inpt-area">
		        <i class="fa fa-eye-slash fa-lg inpt-i"></i>
		        <input type="password" class="inpt" name="password" required="required" placeholder="Mot de passe">
		    </div>
		    <input type="submit" name="login" value="Connexion" class="btn btn-main btn-bk">
		    <div class="forgot text-center"><a href="#">Mot de passe oublié ?</a></div>
		    <div class="respons br-rd text-center"></div>
		    <div class="other-action">
		        <a href="#" class="btn btn-main-inv" data-target="signup">Créer un compte</a>
		    </div>
		</form>
		<!-- include signup Form -->	
		<form class="signup info-form br-3 br-rd <?php echo $signup; ?> authen">
			<input type="hidden" name="subscribe" value="subscribe">
		    <div class="inpt-area">
		        <i class="fa fa-phone fa-lg inpt-i"></i>
		        <input type="phone" class="inpt" name="tel-num" required="required" placeholder="Numero Tel" <?php echo $signFocus; ?>>
		    </div>
		    <div class="inpt-area">
		        <i class="fa fa-at fa-lg inpt-i"></i>
		        <input type="text" class="inpt" name="email" required="required" placeholder="Email">
		    </div>
		    <div class="inpt-area">
		        <i class="fa fa-user fa-lg inpt-i"></i>
		        <input type="text" class="inpt" name="first-name" required="required" placeholder="Nom">
		    </div>
		    <div class="inpt-area">
		        <i class="fa fa-map-marker fa-lg inpt-i"></i>
		        <input type="text" class="inpt" name="adress" required="required" placeholder="Adresse">
		    </div>
		    <div class="inpt-area">
		        <i class="fa fa-eye-slash fa-lg inpt-i"></i>
		        <input type="password" class="inpt" name="password" required="required" placeholder="Mot de passe">
		    </div>
		    <input type="submit" name="login" value="Créer" class="btn btn-main btn-bk">
		    <div class="respons br-rd text-center"></div>
		    <div class="other-action">
		        <a href="#" class="btn btn-main-inv" data-target="login">Connecter</a>
		    </div>
		</form>
	</div>
    <!-- fly message -->
    <div id="fly-msg" class="br-rd"></div>
<?php 
/******* include the footer *******/
include_once 'inc/templates/footer.php'; 
} ?>