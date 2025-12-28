<?php
$others = ' WHERE cat_level = 0';
$fathers = $category->selectCategorys($others);
?>
<!-- start signup form -->
<form id="new-ele" enctype="multipart/form-data" class="signup-side dark-shad" data-dest="category">
	<div class="left-side">
		<div class="input-area">
			<label>Nom Categorie</label>
			<input type="text" name="cat_name" class="dark-shad" id="cat_name">
			<input type="hidden" name="new-cat" value="new">
			<input type="hidden" name="admin" value="<?php echo $_SESSION['admin']['id']; ?>">
		</div>
		<div class="input-area">
			<label>Description Categorie</label>
			<input type="text" name="desc" class="dark-shad" id="description">
		</div>
		<div class="input-area">
			<label>Image De Produit</label>
			<input type="file" class="dark-shad" name="catpic">
		</div>
	</div>
	<div class="right-side">
		<div class="input-area">
			<label>Niveau de Catégorie</label>
			<select name="level" class="dark-shad inpt" id="level">
				  <option value="0">Catégorie</option>
				  <option value="1">Sous Catégorie</option>
			</select>
		</div>
		<div class="input-area">
			<label>Catégorie PÈRE</label>
			<select name="father" class="dark-shad inpt" id="father" >
				<option value=""></option>
				<?php
				foreach ($fathers as $father):
				    echo '<option value="'.$father['cat_id'].'">'.$father['cat_name'].'</option>';	  
				endforeach;
				?>
			</select>
		</div>
	</div>
	<input type="submit" name="submit" class="btn btn--green new-add dark-shad" value="Ajouter">
	<div id="form-result"></div>
</form>