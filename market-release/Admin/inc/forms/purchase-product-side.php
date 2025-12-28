<?php 
for($i = 0; $i < $num; $i++){ ?>
	<div class="product-form">
		<div class="input-area">
			<label>Code Barre</label>
			<input type="text" class="dark-shad" name="code-<?php echo $i;?>" value="0"  required>
		</div>
		<div class="input-area">
			<label>Quantitie</label>
			<input type="number" class="dark-shad qnt-<?php echo $i;?>" data-num="" name="qnt-<?php echo $i;?>" value="0"  required>
		</div>
		<div class="input-area">
			<label>Prix D'achat</label>
			<input type="number" class="dark-shad buy" data-num="<?php echo $i;?>" name="buy-<?php echo $i;?>" value="0"  required>
		</div>
		<div class="input-area">
			<label>Prix De Vent</label>
			<input type="number" class="dark-shad" name="sell-<?php echo $i;?>" value="0"  required>
		</div>
	</div>
<?php } ?>