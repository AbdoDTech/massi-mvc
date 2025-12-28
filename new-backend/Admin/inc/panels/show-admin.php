<div class="caption dark-shad">
	<span class="round-img"><img src="../Libs/images/user-avatar.jpg" alt="user-avatare"></span>
</div>

<div class="all-user-info dark-shad">
	<ul>

		<li><span class="title">Nom d'utilisateur :</span><?php echo $admin_info['admin_name']; ?></li>
		<li><span class="title">Nom & Prenom :</span><?php echo $admin_info['full_name']; ?></li>
		<li><span class="title">Role :</span><?php echo $admin_info['role']; ?></li>
		<li>
			<span class="title">Total des Commandes :</span>
			<?php echo $admin_info['order_tr']; ?> Command
			<i class="fa fa-caret-down fa-2x colored"></i>
		</li>
		<li>
			<span class="title">Commentaire Aprouve :</span>
			<?php echo $admin_info['comm_aprouve']; ?> Commentair
			<i class="fa fa-caret-down fa-2x colored"></i>
		</li>
		<li>
			<span class="title">Produite Ajouter :</span>
			<?php echo $admin_info['prod_add']; ?> Produite
			<i class="fa fa-caret-down fa-2x colored"></i>
		</li>

	</ul>
</div>