<!-- start new-admin form -->
<form class="signup-side dark-shad" id="newelement" data-dest="admins">
	<div class="left-side">
		<div class="input-area">
			<label>Nom d'utilisatur</label>
			<input type="text" name="name" class="dark-shad" id="admin_name" required="required">
			<input type="hidden" name="new-admin" value="add-admin">
		</div>
		<div class="input-area">
			<label>Nom & Prenom</label>
			<input type="text" name="fullname" class="dark-shad" id="fullname" required="required">
		</div>
		<div class="input-area">
			<label>Email</label>
			<input type="email" name="email" class="dark-shad" id="email" required="required">
		</div>
	</div>
	<div class="right-side">
		<div class="input-area">
			<label>Mot D'pass</label>
			<input type="password" name="password" class="dark-shad" id="password" required="required">
		</div>
		<div class="input-area">
			<label>Role</label>
			<select name="role" class="dark-shad inpt" id="role" >
				  <option value="admin">Admin</option>
				  <option value="moderateur">Modérateur</option>
				  <option value="livreur">Livreur</option>
				  <option value="boss">Boss</option>
			</select>
		</div>
	</div>
	<button class="btn btn--green new-add dark-shad">Ajouter</button>
	<div id="form-result"></div>
</form>