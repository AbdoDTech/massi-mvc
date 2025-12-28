<?php
$others = ' WHERE cat_level = 1';
$fathers = $category->selectCategorys($others);
$his_cat = $category->selectCategory($prod_info['prod_cat']);
?>
<!-- start edit form -->
<form id="edit-ele" enctype="multipart/form-data" class="signup-side dark-shad" data-dest="product">
	<div class="left-side">
		<div class="input-area">
			<label>Nom De Produit</label>
			<input type="text" class="dark-shad" value="<?php echo $prod_info['prod_name']; ?>" name="edit-name">
			<input type="hidden" value="<?php echo $prod_info['prod_id']; ?>" name="prod_id">
		</div>
		<div class="input-area">
			<label>Description</label>
			<input type="text" class="dark-shad" value="<?php echo $prod_info['prod_desc']; ?>" name="desc">
		</div>
		<div class="input-area">
			<label>Prix D'Achat</label>
			<input type="number" class="dark-shad" value="<?php echo $prod_info['prod_buy']; ?>" name="buy-pric">
		</div>
		<div class="input-area">
			<label>Prix D'Vent</label>
			<input type="number" class="dark-shad" value="<?php echo $prod_info['prod_sell']; ?>" name="sell-pric">
		</div>
		<div class="input-area">
			<label>Poid</label>
			<input type="number" class="dark-shad" value="<?php echo $prod_info['weight']; ?>" name="weight">
		</div>
	</div>

	<div class="right-side">
		<div class="input-area">
			<label>Quantitie</label>
			<input type="number" class="dark-shad" value="<?php echo $prod_info['prod_quanti']; ?>" name="quanti">
		</div>
		<div class="input-area">
			<label>Alert</label>
			<input type="number" class="dark-shad" value="<?php echo $prod_info['alert']; ?>" name="alert">
		</div>
		<div class="input-area">
			<label>Categorie</label>
			<select class="dark-shad inpt" name="cat" required="required">
				<option value="<?php echo $his_cat['cat_id'] ?>"><?php echo $his_cat['cat_name'] ?></option>
				<?php
				foreach ($fathers as $father):
				    echo '<option value=" ' . $father['cat_id'] . ' ">' . $father['cat_name'] . '</option>';
				endforeach;
				?>
			</select>
		</div>
		<div class="input-area">
			<label>Codebar</label>
			<input type="text" class="dark-shad" value="<?php echo $prod_info['prod_cod']; ?>" name="codebar">
		</div>
		<div class="input-area">
			<label>Image De Produit</label>
			<input type="file" class="dark-shad" name="prodpic">
			<input type="hidden" class="dark-shad" name="oldpic" value="<?php echo $prod_info['prod_img']; ?>">
		</div>
	</div>
	<input type="submit" name="submit" class="btn btn--green new-add dark-shad" value="Modifie">
	<div id="form-result"></div>
</form>