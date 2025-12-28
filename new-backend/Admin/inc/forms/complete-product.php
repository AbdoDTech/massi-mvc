<!-- start signup form -->
<form id="new-ele" enctype="multipart/form-data" class="signup-side dark-shad" data-dest="product">
	<div class="left-side">
		<div class="input-area">
			<label>Nom De Produit</label>
			<input type="text" class="dark-shad" name="name" required="required">
			<input type="hidden" name="detail" value="<?php echo $id;?>">
		</div>
		<div class="input-area">
			<label>Description</label>
			<input type="text" class="dark-shad" name="desc" required="required">
		</div>
		<div class="input-area">
			<label>Prix D'Achat</label>
			<input type="number" class="dark-shad" value="<?php echo $prodDetail['unit_price'];?>" name="buy-pric" required="required">
		</div>
		<div class="input-area">
			<label>Prix D'Vent</label>
			<input type="number" class="dark-shad" name="sell-pric" required="required">
		</div>
		<div class="input-area">
			<label>Poid</label>
			<input type="number" class="dark-shad" name="weight" required="required">
		</div>
	</div>
	<div class="right-side">
		<div class="input-area">
			<label>Quantitie</label>
			<input type="number" class="dark-shad" value="<?php echo $prodDetail['quantitie'];?>" name="quanti" required="required">
		</div>
		<div class="input-area">
			<label>Alert</label>
			<input type="number" class="dark-shad" name="alert">
		</div>
		<div class="input-area">
			<label>Categorie</label>
			<select class="dark-shad inpt" name="cat" required="required">
				<option value=""></option>
				<?php
				foreach ($fathers as $father):
				    echo '<option value="'.$father['cat_id'].'">'.$father['cat_name'].'</option>';
				endforeach; ?>
			</select>
		</div>
		<div class="input-area">
			<label>Codebar</label>
			<input type="text" class="dark-shad" value="<?php echo $prodDetail['code_bar'];?>" name="codebar" required="required">
		</div>
		<div class="input-area">
			<label>Image De Produit</label>
			<input type="file" class="dark-shad" name="prodpic" required="required">
		</div>
	</div>
	<input type="submit" name="submit" class="btn btn--green new-add dark-shad" value="Ajouter">
	<div id="form-result"></div>
</form>