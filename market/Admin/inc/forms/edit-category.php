<?php
$others = ' WHERE cat_level = 0';
$fathers = $category->selectCategorys($others);
$his_father = $category->selectCategory($category_info['cat_father']);
?>
<!-- start signup form -->
<form id="edit-ele" enctype="multipart/form-data" class="signup-side dark-shad" data-dest="category">
	<div class="left-side">
		<div class="input-area">
			<label>Nom Categorie</label>
			<input type="text" name="cat_name" value="<?php echo $category_info['cat_name']; ?>" class="dark-shad">
			<input type="hidden" name="edit-cat" value="<?php echo $category_info['cat_id']; ?>">
			<input type="hidden" name="admin" value="<?php echo $_SESSION['admin']['id']; ?>" id="admin">
		</div>
		<div class="input-area">
			<label>Description Categorie</label>
			<input type="text" name="cat_desc" value="<?php echo $category_info['cat_description']; ?>" class="dark-shad">
		</div>
		<div class="input-area">
			<label>Image De catégorie</label>
			<input type="file" class="dark-shad" name="catpic">
			<input type="hidden" class="dark-shad" name="oldpic" value="<?php echo $category_info['cat_picture']; ?>">
		</div>
	</div>
	<div class="right-side">
		<div class="input-area">
			<label>Niveau de Catégorie</label>
			<select class="dark-shad inpt" name="level" id="level">
				  <option value="0" <?php if($category_info['cat_level'] == 0) echo 'selected'; ?>>Catégorie</option>
				  <option value="1" <?php if($category_info['cat_level'] == 1) echo 'selected'; ?>>Sous Catégorie</option>
			</select>
		</div>
		<div class="input-area">
			<label>Catégorie PÈRE</label>
			<select class="dark-shad inpt" name="father" id="father">
				<option value="0<?php echo $his_father['cat_id']; ?>"><?php echo $his_father['cat_name']; ?></option>
				<?php
				foreach ($fathers as $father):
				    echo '<option value="'.$father['cat_id'].'">'.$father['cat_name'].'</option>';
				endforeach;
				?>
			</select>
		</div>
	</div>
	<input type="submit" name="submit" class="btn btn--green new-add dark-shad" value="Modifie">
	<div id="form-result"></div>
</form>