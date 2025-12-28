<div class="caption dark-shad">
	<span class="round-img"><img src="../Libs/images/user-avatar.jpg" alt="user-avatare"></span>
	<ul class="important-info">
		<li class="user user-name"><?php echo $client_info['fname'] . ' ' . $client_info['lname']; ?></li>
	</ul>
</div>

<div class="all-user-info dark-shad">
	<ul>
		<li><span class="title">Adress Email :</span><?php echo $client_info['email']; ?></li>
		<li><span class="title">Numero de Telephone : </span>0<?php echo $client_info['phone_num']; ?></li>
		<li><span class="title">Adresse :</span><?php echo $client_info['adress']; ?></li>
		<li><span class="title">Date D'naissance :</span><?php echo $client_info['date_birth']; ?></li>
		<li><span class="title">Date D'inscription :</span><?php echo $client_info['date_of_join']; ?></li>
		<li id="his-orders" data-id="<?php echo $client_info['user_id']; ?>">
			<span class="title">Total des Commandes :</span>
			<?php echo $client_info['num_orders']; ?> Command
		</li>
	</ul>
</div>