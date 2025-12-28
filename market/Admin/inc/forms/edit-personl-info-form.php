<form class="edit-infor active edit-my-info" id="cng-all">
	<div class="left-side form-side">
		<div class="input-area">
			<label>Nom d'utilisateur</label>
			<input type="text" name="user" value="<?php echo $admin['admin_name']; ?>" class="dark-shad">
			<input type="hidden" name="prsnl-info" value="yes">
		</div>
		<div class="input-area">
			<label>Email</label>
			<input type="email" name="email" value="<?php echo $admin['admin_email']; ?>" class="dark-shad">
		</div>
		<div class="input-area">
			<label>Nom et PréNom</label>
			<input type="text" name="name" value="<?php echo $admin['full_name']; ?>" class="dark-shad">
		</div>
	</div>
	<div class="right-side form-side">
		<div class="input-area adress-area">
			<label>Role</label>
			<input type="text" name="role" class="dark-shad" value="<?php echo $admin['role']; ?>" readonly>
		</div>
		<div class="input-area">
			<label>Mot d'pass</label>
			<input type="password" name="password" class="dark-shad" required>
		</div>
		<input type="submit" name="update" value="Modifie" class="btn btn--green prs-info-btn dark-shad">
	</div>
	<div class="result" id="result"></div>
</form>