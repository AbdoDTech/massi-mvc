<?php
	/* select user info */
	$id = $_SESSION['admin']['id'];
	$admin = $admins->selectAdmin($id);
	/* select layout info */
	$lay = $layout->selectLayout();
?>
<div class="setting">
	<!-- personel info form -->
	<div class="personel-info dark-shad">
		<div class="personel-info-head">
			<span class="head-icon active" data-target="cng-all">Changer Les Information Personel </span>
			<span class="head-icon" data-target="cng-pwd">Changer Votre Mot D'pass </span>
		</div>
		<div class="personel-info-body">
			<?php include_once 'inc/forms/edit-personl-info-form.php';
			include_once 'inc/forms/edit-password-form.php'; ?>
		</div>
	</div>
	<?php if($_SESSION['admin']['position'] === 'boss'){ ?>
	<!-- layout form -->
	<div class="layout-setting">
		<div class="layout-head dark-shad"><h3>Les Information De L'interface Client</h3></div>
		<form class="lay-out-form dark-shad" id="lay-out">
			<div class="left-side form-side">
				<div class="input-area">
					<label>Nom de Site</label>
					<input type="text" name="name" value="<?php echo $lay['site_name'];?>" class="dark-shad">
					<input type="hidden" name="edit-layout">
				</div>
				<div class="input-area">
					<label>Tag-Line Titre</label>
					<input type="text" name="title" value="<?php echo $lay['tag_title'];?>" class="dark-shad">
				</div>
				<div class="input-area">
					<label>Tag-Line Paragraphe</label>
					<textarea name="desc" class="dark-shad"><?php echo $lay['tag_desc'];?></textarea>
				</div>
			</div>
			<div class="right-side form-side">
				<div class="input-area adress-area">
					<label>Logo</label>
					<input type="file" name="logo" class="dark-shad">
					<input type="hidden" name="old-logo" value="<?php echo $lay['site_logo'];?>">
				</div>
				<div class="input-area">
					<label>Mot De Pass</label>
					<input type="password" name="password" class="dark-shad" required>
				</div>
				<input type="submit" name="update" value="Modifie" class="btn btn--green prs-info-btn dark-shad">
			</div>
			<div class="result" id="result"></div>
		</form>
	</div>
	<?php } ?>
</div>