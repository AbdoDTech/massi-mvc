<h2 class="instractions-head">Aide et Instructions</h2>
<div class="instractions br br-rd">
	<div class="help br-3 br-rd">
		<h4>1) Si vous souhaitez modifier l'une de vos informations personnelles (Email, Nom, Prénom, Adresse, Date de naissance, Numéro de téléphone) :</h4>
		<p>- cliquez sur le lien Changer Les Information Personel.</p>
		<p>- changez le champ que vous voulez changer (un ou plusieurs).</p>
		<p>- écrivez votre mot de passe dans le champ mot de passe.</p>
		<p>- cliquez sur le bouton modifier.</p>
	</div>
	<div class="help br-3 br-rd">
		<h4>2) Si vous souhaitez modifier Votre Mot De Passe :</h4>
		<p>- cliquez sur le lien changer votre mot de passe.</p>
		<p>- écrivez votre nouveau mot de passe dans le premier champ.</p>
		<p>- confirmez le nouveau mot de passe dans le deuxième champ.</p>
		<p>- écrivez votre ancien mot de passe dans le troisième champ.</p>
		<p>- cliquez sur le bouton modifier.</p>
	</div>
</div>
<div class="client-info">
	<div class="client-info-head fx sb">
		<h3 class="head-icon br-rd active" data-target="cng-all"><i class="fa fa-user"></i>Changer Les Information Personel </h3>
		<h3 class="head-icon br-rd" data-target="cng-pwd"><i class="fa fa-eye"></i>Changer Votre Mot D'pass </h3>
	</div>
	<div class="client-info-body">

		<form class="edit-form active fx sb" id="cng-all">
			<input type="hidden" name="edit-all"><input type="hidden" name="edit-prs-inf" value="yes">
			<div class="left-side form-side">
				<div class="inpt-area">
					<i class="fa fa-at fa-lg inpt-i"></i>
					<input type="email" name="email" class="inpt" value="<?=$user['email']; ?>" placeholder="Votre Email">
				</div>
				<div class="inpt-area">
					<i class="fa fa-user fa-lg inpt-i"></i>
					<input type="text" name="name" class="inpt" value="<?=$user['fname']; ?>" placeholder="Votre Nom">
				</div>
				<div class="inpt-area">
					<i class="fa fa-user fa-lg inpt-i"></i>
					<input type="text" name="lname" class="inpt" value="<?=$user['lname']; ?>" placeholder="Votre Prénom">
				</div>
				<div class="inpt-area">
					<i class="fa fa-calender fa-lg inpt-i"></i>
					<input type="date" name="birth" class="inpt" value="0<?=$user['date_birth']; ?>" placeholder="Votre Date De Naissance">
				</div>
				<div class="inpt-area adress-area">
					<i class="fa fa-map-marker fa-lg inpt-i"></i>
					<input type="text" name="adress" class="inpt" value="<?=$user['adress']; ?>" placeholder="Votre Adress">
				</div>
			</div>
			<div class="right-side form-side">
				<div class="inpt-area">
					<i class="fa fa-phone fa-lg inpt-i"></i>
					<input type="number" name="phone" class="inpt" value="0<?=$user['phone_num']; ?>" placeholder="Votre Numero De Telephon">
				</div>
				<div class="inpt-area">
					<i class="fa fa-eye-slash fa-lg inpt-i"></i>
					<input type="password" name="password" class="inpt" required="required" placeholder="Votre Mot De Pass">
				</div>
				<input type="submit" name="update" value="Modifie" class="btn btn-main btn-bk prs-info-btn">
				<div class="result text-center br-rd" id="result"></div>
			</div>
		</form>

		<form class="edit-form fx sb" id="cng-pwd">
			<input type="hidden" name="edit-pass"><input type="hidden" name="edit-prs-inf" value="yes">
			<div class="left-side form-side">
				<div class="inpt-area">
					<input type="password" name="npassword" class="inpt" placeholder="nouveau mot d'pass">
				</div>
				<div class="inpt-area">
					<input type="password" name="npassword1" class="inpt" placeholder="confirmer mot d'pass">
				</div>
				<div class="inpt-area">
					<input type="password" name="opassword" class="inpt" placeholder="Votre Ancien Mot d'pass">
				</div>
			</div>
			<div class="right-side form-side">
				<input type="submit" name="update" value="Modifie" class="btn btn-main btn-bk prs-info-btn">
				<div class="result text-center br-rd" id="result"></div>
			</div>
		</form>
	</div>
</div>