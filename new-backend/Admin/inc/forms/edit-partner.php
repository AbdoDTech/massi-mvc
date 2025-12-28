<?php
$level = $info['partner_level'] == 1 ? 'Partenair Officiel' : 'Partenair Semple';
$duration = (strtotime($info['duration']) - strtotime($info['add_date'])) / 2592000;
$dure = round($duration);
?> 
<!-- start signup form -->
<form id="edit-ele" enctype="multipart/form-data" class="signup-side dark-shad" data-dest="partners">
	<div class="left-side">
		<div class="input-area">
			<label>Nom De Partenair</label>
			<input type="text" class="dark-shad" name="name" value="<?php echo $info['partner_name'];?>">
			<input type="hidden" name="edit-partner" value="<?php echo $id;?>">
		</div>
		<div class="input-area">
			<label>Description</label>
			<input type="text" class="dark-shad" name="desc" value="<?php echo $info['partner_desc'];?>">
		</div>
		<div class="input-area">
			<label>La Marque</label>
			<input type="text" class="dark-shad" name="brand" value="<?php echo $info['partner_brand'];?>">
		</div>
	</div>
	<div class="right-side">
		<div class="input-area">
			<label>Niveau</label>
			<select class="dark-shad inpt" name="level">
				<option value="<?php echo $info['partner_level'];?>"><?php echo $level;?></option>
				<option value="1">Partenair Officiel</option>
				<option value="2">Partenair Semple</option>
			</select>
		</div>
		<div class="input-area">
			<label>Logo De Partenair</label>
			<input type="file" class="dark-shad" name="logo">
			<input type="hidden" name="old-logo" value="<?php echo $info['partner_logo'];?>">
		</div>
		<div class="input-area">
			<label>Durée De La Publicité (par mois)</label>
			<input type="number" class="dark-shad" name="duration" value="<?php echo $dure;?>">
			<input type="hidden" name="starting" value="<?php echo $info['add_date'];?>">
		</div>
	</div>
	<input type="submit" name="submit" class="btn btn--green new-add dark-shad" value="Ajouter">
	<div id="form-result"></div>
</form>