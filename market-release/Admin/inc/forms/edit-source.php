 <!-- start signup form -->
<form id="updatsrc" enctype="multipart/form-data" class="signup-side dark-shad" data-dest="sources">
	<div class="left-side">
		<div class="input-area">
			<label>Nom De Fournisseur</label>
			<input type="text" class="dark-shad" name="name" value="<?php echo $source['source_name'];?>">
			<input type="hidden" name="edit-source" value="<?php echo $id;?>">
		</div>
		<div class="input-area">
			<label>Numero De Telephone</label>
			<input type="number" class="dark-shad" name="number" value="0<?php echo $source['phone'];?>">
		</div>
	</div>
	<div class="right-side">
		<div class="input-area">
			<label>Categorie</label>
			<select class="dark-shad inpt" name="cat">
				<option value="<?php echo $source['category'];?>"><?php echo $source['category'];?></option>
				<?php
				foreach ($categorys as $cat):
				    echo '<option value="'.$cat['cat_name'].'">'.$cat['cat_name'].'</option>';
				endforeach; ?>
			</select>
		</div>
		<div class="input-area">
			<label>Marque</label>
			<input type="text" class="dark-shad" name="brand" value="<?php echo $source['brand'];?>">
		</div>
	</div>
	<input type="submit" name="submit" class="btn btn--green new-add dark-shad" value="Modifie">
	<div id="form-result"></div>
</form>