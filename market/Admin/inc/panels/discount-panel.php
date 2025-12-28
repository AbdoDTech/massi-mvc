<form id="disc-prod">
	<h4> <?php echo $prod_info['prod_desc'];?></h4>
	<div class="input-area">
		<label>Prix D'achat </label>
		<input type="hidden" name="discount" value="<?php echo $id; ?>">
		<input type="number" class="dark-shad" name="buy-price" value="<?php echo $prod_info['prod_buy'];?>" id="buy-price" readonly>
	</div>
	<div class="input-area">
		<label>Ancien Prix D'vent</label>
		<input type="number" class="dark-shad" value="<?php echo $prod_info['prod_sell']; ?>" name="old-price" id="old-price" readonly>
	</div>
	<div class="input-area">
		<label>Nouveau Prix D'vent</label>
		<input type="number" class="dark-shad action-prov" name="new-price" id="new-price" value="0" data-tar="price" autofocus="autofocus">
	</div>
	<div class="input-area">
		<label>Pourcentage à Diminué</label>
		<input type="number" class="dark-shad action-prov" name="percentag" id="percent" value="100" data-tar="percent">
		<i class="fa fa-ratio fa-lg"></i>
	</div>
	<div id="disc-result"></div>
	<input type="submit" name="submit" value="Confirmer La Remise" class="btn btn--blue btn--block" id="send-btn">
</form>