<div class="all-cat-info dark-shad">
	<ul>
		<li><span class="title">Numero d'vent :</span><?php echo $sell_info['number']; ?></li>
		<li><span class="title">Servier par :</span><?php echo $sell_info['admin']; ?></li>
		<li><span class="title">Vendu le :</span><?php echo $sell_info['sell_date']; ?></li>
		<li class="more">
			<span class="title">Prix Total :</span>
			<?php echo $sell_info['price']; ?>.00 DA
			<i class="fa fa-caret-down fa-2x colored"></i>
		</li>
		<ul id="detaile">
			<li><span>Nom De Produit</span> <span>Prix</span> <span>Quantitie</span></li>
			<?php 
			foreach ($sell_detaile as $detaile){
				$produit = $product->selectProduct($detaile['prod_id']);
				echo '<li>
						<span>'.$produit['prod_name'].' '.$produit['prod_desc'].'</span>
						<span>'.$detaile['quantite'].' Piece</span>
						<span>'.$detaile['price'].'.00 DA</span>
					  </li>';
			} ?>	
		</ul>
	</ul>
</div>