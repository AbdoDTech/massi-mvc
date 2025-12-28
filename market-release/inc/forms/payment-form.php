<form class="client-order-info" id="set-order">
	<div class="left-side form-side">
		<div class="input-area">
			<label>Nom</label>
			<input type="text" name="name" value="<?php echo $name; ?>">
		</div>
		<div class="input-area">
			<label>Email</label>
			<input type="email" name="email" value="<?php echo $email; ?>">
		</div>
		<div class="input-area">
			<label>Mot d'pass</label>
			<input type="password" name="password">
		</div>
		<div class="input-area">
			<label>Numero Tel</label>
			<input type="number" name="phone" value="0<?php echo $phone; ?>">
		</div>
	</div>
	<div class="right-side form-side">
		<div class="input-area adress-area">
			<label>Adresse</label>
			<input type="text" name="adress" value="<?php echo $adress; ?>">
		</div>
		<div class="input-area sele">
			<label>Type De Payment</label>
			<select name="pay" class="inpt">
				  <option value="A La Livraison">A La Livraison</option>
			</select>
		</div>
		<div class="input-area sele">
			<label>Type De Livraison</label>
			<select name="delivry" class="inpt" id="delivry">
				  <option value="Standard">Standard</option>
				  <option value="Express">Express</option>
			</select>
		</div>
		<input type="submit" name="signup" value="Commande" class="btn btn--green order-btn">
		<div class="result text-center br-rd" id="result"></div>
	</div>
</form>