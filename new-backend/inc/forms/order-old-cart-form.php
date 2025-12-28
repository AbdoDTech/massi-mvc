<form class="order-old-cart">
	<h3 class="text-center">Confirmer Vous Information De Command</h3>
	<input type="hidden" name="order-id" value="<?php echo $order; ?>">
	<div class="inpt-area adress-area">
		<i class="fa fa-map-marker  fa-lg inpt-i"></i>
		<input type="text" name="adress" class="inpt" value="<?php echo $user['adress']; ?>" required="required">
	</div>
	<div class="inpt-area sele">
		<select name="delivry" class="inpt" id="delivry">
			<option value="Standard">Type de Livraison</option>
			<option value="Standard">Standard</option>
			<option value="Express">Express</option>
		</select>
	</div>
	<div class="inpt-area">
		<i class="fa fa-eye-slash  fa-lg inpt-i"></i>
		<input type="password" name="password" class="inpt" required="required" placeholder="Entre Votre Mot De Pass">
	</div>
	<?php echo $hide; ?>
	<input type="submit" name="old-cart" value="Confirmer La Command" class="btn btn-main order-btn btn-bk">
	<div class="result text-center br-rd" id="result"></div>
</form>