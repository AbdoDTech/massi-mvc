<form class="edit-infor active edit-form" id="cng-all">
	<input type="hidden" name="edit-all"><input type="hidden" name="edit-prs-inf" value="yes">
	<div class="left-side form-side">
		<div class="input-area">
			<label>Email</label>
			<input type="email" name="email" value="<?php echo $user['email']; ?>">
		</div>
		<div class="input-area">
			<label>Nom</label>
			<input type="text" name="name" value="<?php echo $user['fname']; ?>">
		</div>
		<div class="input-area">
			<label>PréNom</label>
			<input type="text" name="lname" value="<?php echo $user['lname']; ?>">
		</div>
		<div class="input-area">
			<label>Date De naissance</label>
			<input type="date" name="birth" value="0<?php echo $user['date_birth']; ?>">
		</div>
	</div>
	<div class="right-side form-side">
		<div class="input-area adress-area">
			<label>Adresse</label>
			<input type="text" name="adress" value="<?php echo $user['adress']; ?>">
			<span class="map-btn" id="maps">Map</span>
		</div>
		<div class="input-area">
			<label>Numero Tel</label>
			<input type="number" name="phone" value="0<?php echo $user['phone_num']; ?>">
		</div>
		<div class="input-area">
			<label>Mot d'pass</label>
			<input type="password" name="password" required>
		</div>
		<input type="submit" name="update" value="Modifie" class="btn btn--green prs-info-btn dark-shad">
		<div class="result text-center br-rd" id="result"></div>
	</div>
</form>