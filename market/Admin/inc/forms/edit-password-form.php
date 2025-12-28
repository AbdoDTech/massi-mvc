<form class="pass-edit edit-my-info" id="cng-pwd">
	<div class="left-side form-side">
		<div class="input-area">
			<label>Votre Neveau Mot d'pass</label>
			<input type="password" name="pass-1" class="dark-shad" placeholder="nouveau mot d'pass">
			<input type="hidden" name="prsnl-pswd">
		</div>
		<div class="input-area">
			<label>Confirmer Le Neveau Mot d'pass</label>
			<input type="password" name="pass-2" class="dark-shad" placeholder="confirmer mot d'pass">
		</div>
	</div>
	<div class="right-side form-side">	
		<div class="input-area">
			<label>Votre Ancien Mot d'pass</label>
			<input type="password" name="pass-o" class="dark-shad" placeholder="ancien mot d'pass">
		</div>
		<input type="submit" name="update" value="Modifie" class="btn btn--green prs-info-btn dark-shad">
	</div>
	<div class="result text-center" id="result"></div>
</form>