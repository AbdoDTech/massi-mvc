<!-- start signup form -->
<form class="signup-side dark-shad" id="newelement" data-dest="clients">
	<div class="left-side">
		<div class="input-area">
			<label>Email</label>
			<input type="email" name="email" class="dark-shad" id="email" required="required">
			<input type="hidden" name="new-client" value="add-client">
		</div>
		<div class="input-area">
			<label>Nom</label>
			<input type="text" name="fname" class="dark-shad" id="nom" required="required">
		</div>
		<div class="input-area">
			<label>Prénom</label>
			<input type="text" name="lname" class="dark-shad" id="prenom" required="required">
		</div>
		<div class="input-area">
			<label>Date D'naissance</label>
			<input type="date" name="birth" class="dark-shad" id="naissance" required="required">
		</div>
	</div>
	<div class="right-side">
		<div class="input-area">
			<label>Numero Tel</label>
			<input type="number" name="number" class="dark-shad" id="numero" required="required">
		</div>
		<div class="input-area">
			<label>Adress</label>
			<input type="text" name="adress" class="dark-shad" id="adress" required="required">
		</div>
		<div class="input-area">
			<label>Mot d'pass</label>
			<input type="password" name="pass" class="dark-shad" id="motdpass" required="required">
		</div>
	</div>
	<button class="btn btn--green new-add dark-shad">Ajouter</button>
	<div id="form-result"></div>
</form>