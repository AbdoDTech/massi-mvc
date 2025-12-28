 <!-- start signup form -->
<form id="new-ele" enctype="multipart/form-data" class="signup-side dark-shad" data-dest="partners">
	<div class="left-side">
		<div class="input-area">
			<label>Nom De Partenair</label>
			<input type="text" class="dark-shad" name="name">
			<input type="hidden" name="new-partner">
		</div>
		<div class="input-area">
			<label>Description</label>
			<input type="text" class="dark-shad" name="desc">
		</div>
		<div class="input-area">
			<label>La Marque</label>
			<input type="text" class="dark-shad" name="brand">
		</div>
	</div>
	<div class="right-side">
		<div class="input-area">
			<label>Niveau</label>
			<select class="dark-shad inpt" name="level">
				<option value="1">Partenair Officiel</option>
				<option value="2">Partenair Semple</option>
			</select>
		</div>
		<div class="input-area">
			<label>Logo De Partenair</label>
			<input type="file" class="dark-shad" name="logo">
		</div>
		<div class="input-area">
			<label>Durée De La Publicité (par mois)</label>
			<input type="number" class="dark-shad" name="duration">
		</div>
	</div>
	<input type="submit" name="submit" class="btn btn--green new-add dark-shad" value="Ajouter">
	<div id="form-result"></div>
</form>