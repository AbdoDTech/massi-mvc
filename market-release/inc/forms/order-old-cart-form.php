<form class="order-old-cart">
	<h3>Confirmer Vous Information De Command</h3>
	<input type="hidden" name="order-id" value="<?php echo $order; ?>">
	<div class="input-area adress-area">
		<label>Adresse : </label>
		<input type="text" name="adress" class="input-spc" value="<?php echo $user['adress']; ?>" required="required">
		<span class="map-btn" id="maps">Map</span>
	</div>
	<div class="input-area sele">
		<label>Livraison : </label>
		<select name="delivry" class="inpt input-spc" id="delivry">
			<option value="Standard">Standard</option>
			<option value="Express">Express</option>
		</select>
	</div>
	<div class="input-area">
		<label>Mot d'pass : </label>
		<input type="password" name="password" class="input-spc" required="required" placeholder="Entre Votre Mot De Pass">
	</div>
	<?php echo $hide; ?>
	<input type="submit" name="old-cart" value="Confirmer La Command" class="btn btn--green order-btn">
	<div class="result text-center br-rd" id="result"></div>
</form>