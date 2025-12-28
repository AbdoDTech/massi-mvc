<form class="pass-edit edit-form" id="cng-pwd">
	<input type="hidden" name="edit-pass"><input type="hidden" name="edit-prs-inf" value="yes">
	<div class="left-side form-side">
		<div class="input-area">
			<label>Votre Nouveau Mot d'pass</label>
			<input type="password" name="npassword" placeholder="nouveau mot d'pass">
		</div>
		<div class="input-area">
			<label>Confirmer Le Nouveau Mot d'pass</label>
			<input type="password" name="npassword1" placeholder="confirmer mot d'pass">
		</div>
	</div>
	<div class="right-side form-side">	
		<div class="input-area">
			<label>Votre Ancien Mot d'pass</label>
			<input type="password" name="opassword" placeholder="ancien mot d'pass">
		</div>
		<input type="submit" name="update" value="Modifie" class="btn btn--green prs-info-btn">
		<div class="result text-center br-rd" id="result"></div>
	</div>
</form>