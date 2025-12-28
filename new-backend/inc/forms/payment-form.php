<form class="client-order-info fx sb" id="set-order">
	<div class="left-side form-side">
		<div class="inpt-area">
    		<i class="fa fa-user fa-lg inpt-i"></i>
			<input type="email" name="email" class="inpt" value="<?php echo $email; ?>" placeholder="Email">
		</div>
		<div class="inpt-area">
    		<i class="fa fa-phone fa-lg inpt-i"></i>
			<input type="phone" name="phone" class="inpt" value="0<?php echo $phone; ?>" placeholder="Numero De Telephone">
		</div>
		<div class="inpt-area adress-area">
    		<i class="fa fa-map-marker fa-lg inpt-i"></i>
			<input type="text" name="adress" class="inpt" value="<?php echo $adress; ?>" placeholder="Adress">
		</div>
		<div class="inpt-area">
    		<i class="fa fa-eye-slash fa-lg inpt-i"></i>
			<input type="password" name="password" class="inpt" placeholder="Mot d'pass">
		</div>
	</div>
	<div class="right-side form-side">
		<div class="inpt-area sele">
			<select name="pay" class="inpt inpt-select">
				  <option value="A La Livraison">Type De Payment</option>
				  <option value="A La Livraison">A La Livraison</option>
			</select>
		</div>
		<div class="inpt-area sele">
			<label></label>
			<select name="delivry" class="inpt inpt-select" id="delivry">
				  <option value="Standard">Type De Livraison</option>
				  <option value="Standard">Standard</option>
				  <option value="Express">Express</option>
			</select>
		</div>
		<input type="submit" name="signup" value="Commande" class="btn btn-main order-btn btn-bk">
		<div class="respons br-rd text-center" id="result"></div>
	</div>
</form>