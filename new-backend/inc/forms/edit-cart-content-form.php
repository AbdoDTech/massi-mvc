<form id="edit-my-cart" class="edit-cart">
	<h3 class="text-center panel-header">Modifie Votre Panier</h3>
	<?php
	foreach($products as $prod){ ?>
		<div class="incream-inpt prod-row fx sb">
			<input type="hidden" name="id" class="prd-id" value="<?php echo $prod['id'] ?>">
			<div class="inpt-title"><?php echo $prod['name'] ?></div>
			<div class="inpt-action fx fe br-rd">
				<i class="fa fa-minus change-qnt-val"></i>
				<input type="text" name="quanti" class="inpt val-inpt new-qnt" value="<?php echo $prod['qnt'] ?>">
				<i class="fa fa-plus change-qnt-val"></i>
			</div>
		</div>
	<?php } ?>
	<input type="hidden" name="father" class="father" value="<?php echo $prod['father'] ?>">
	<input type="submit" name="send" class="btn btn-main btn-edit btn-bk" value="enregistre" id="edit-for-ord">
</form>