<?php
/*get sources for new purchase*/
$sources = $resource->selectSources();
?>
<!-- start signup form -->
<form id="newelement" class="signup-side new-chase dark-shad" data-dest="purchase">
	<div class="source-side">
		<div class="input-area">
			<label>Nombre De Produits</label>
			<input type="hidden" name="new-purchase">
			<input type="number" class="dark-shad" name="prod-num" id="prod-num" required="required">
		</div>
		<div class="input-area">
			<label>Nouveau Fournisseur</label>
			<input type="text" class="dark-shad" name="name">
		</div>
		<div class="input-area">
			<label>Ancien Fournisseur</label>
			<select class="dark-shad inpt" name="old">
				<option value=""></option>
				<?php
				foreach ($sources as $source):
				    echo '<option value="'.$source['source_name'].'">'.$source['source_name'].'</option>';
				endforeach; ?>
			</select>
		</div>
	</div>
	<div class="product-side"></div>
	<div class="payment-side">
		<div class="input-area">
			<label>Montant Payé</label>
			<input type="number" class="dark-shad" name="paid" required>
		</div>
		<div class="input-area">
			<label>Montant Total</label>
			<input type="number" class="dark-shad" name="all" id="all" value="0" readonly>
		</div>
	</div>
	<div class="result-side">
		<input type="submit" name="submit" class="btn btn--green new-add dark-shad" value="Ajouter">
		<div id="form-result"></div>
	</div>
</form> 