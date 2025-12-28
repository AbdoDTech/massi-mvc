<div class="new-live-order">
	<form id="prepar-prod">
		<div class="input-area">
			<label>Code-Barre</label>
			<input type="text" class="cod-bar" name="code" autofocus>
		</div>
		<div class="input-area">
			<label>Quantité</label>
			<input type="number" class="quant" name="qnt" value="1">
		</div>
		<input type="hidden" name="counter" id="counter" value="0">
		<input type="submit" name="submit" class="btn btn--blue prp-prd" value="Prochain">
	</form>

	<form class="live-order" id="newelement" data-dest="sells">
		<div class="selected-prods dark-shad"></div>
		<div class="all-prods dark-shad">
			<input type="text" name="total" value="00.00DA" id="t-price" data-price="0" readonly>
			<input type="hidden" name="counter" id="counter-1" value="0">
			<input type="hidden" name="new-sell">
		</div>
		<input type="submit" name="submit" class="btn btn--green new-add" value="Ajouter">
		<div id="form-result"></div>
	</form>
</div>