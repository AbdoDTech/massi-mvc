<h3 class="br br-rd instractions-head">Aide et Instructions</h3>
<div class="instractions br br-rd">
	<div class="help">
		<h5>1) Si vous souhaitez modifier l'une de vos informations personnelles (Email, Nom, Prénom, Adresse, Date de naissance, Numéro de téléphone) :</h5>
		<p>- cliquez sur le lien Changer Les Information Personel.</p>
		<p>- changez le champ que vous voulez changer (un ou plusieurs).</p>
		<p>- écrivez votre mot de passe dans le champ mot de passe.</p>
		<p>- cliquez sur le bouton modifier.</p>
	</div>
	<div class="help">
		<h5>2) Si vous souhaitez modifier Votre Mot De Passe :</h5>
		<p>- cliquez sur le lien changer votre mot de passe.</p>
		<p>- écrivez votre nouveau mot de passe dans le premier champ.</p>
		<p>- confirmez le nouveau mot de passe dans le deuxième champ.</p>
		<p>- écrivez votre ancien mot de passe dans le troisième champ.</p>
		<p>- cliquez sur le bouton modifier.</p>
	</div>
</div>
<div class="client-info br br-rd">
	<div class="client-info-head">
		<span class="head-icon active" data-target="cng-all">Changer Les Information Personel </span>
		<span class="head-icon" data-target="cng-pwd">Changer Votre Mot D'pass </span>
	</div>
	<div class="client-info-body">
		<?php include_once $link.'inc/forms/edit-prsonl-info-form.php'; 
		include_once $link.'inc/forms/edit-password-form.php'; ?>
	</div>
</div>