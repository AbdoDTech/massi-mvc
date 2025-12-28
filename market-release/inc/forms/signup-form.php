<!-- start signup form -->
<div class="column-form signup-side br">
	<div class="form-logo"><a href="index.php"><h2>Echrili</h2></a></div>
	<form action="Controler/authentication.c.php" method="POST" class="auth">
		<div class="input-area">
			<label></label>
			<input type="text" name="first-name" required="required" placeholder="Nom">
		</div>
		<div class="input-area">
			<label></label>
			<input type="email" name="email" required="required" placeholder="Email">
		</div>
		<div class="input-area">
			<label></label>
			<input type="text" name="adress" required="required" placeholder="Adresse">
		</div>
		<div class="input-area">
			<label></label>
			<input type="tel" name="tel-num" required="required" placeholder="Numero Tel">
		</div>
		<div class="input-area">
			<label></label>
			<input type="password" name="password" required="required" placeholder="Mot de passe">
		</div>
		<input type="submit" name="signup" value="S'inscrire" class="btn btn--green login-btn">
		<div class="respons br-rd"></div>
	</form>
</div>