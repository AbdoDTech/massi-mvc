<form id="edit-cart">
	<?php
	foreach($products as $prod){ ?>
		<div class="prod-row input-area text-left">
			<label><?php echo $prod['name'] ?></label>
			<input type="hidden" name="id" class="prd-id" value="<?php echo $prod['id'] ?>">
			<input type="number" name="quanti" class="new-qnt" value="<?php echo $prod['qnt'] ?>">
			<input type="hidden" name="detailId" class="detailId" value="<?php echo $prod['detailId'] ?>">
		</div>
	<?php } ?>
	<input type="submit" name="send" class="btn btn--green btn-edit" value="enregistre" id="edit-for-ord">
</form>