<?php
	echo '<ul id="purchase-detail-result">
		<li class="header">
			<span class="numeric">#</span> 
			<span class="name-prod">Nom de produit</span> 
			<span>Quantitie</span> 
			<span>Prix d\'achat</span> 
			<span>Prix total</span>
		</li>';
		$i = 1;
		foreach ($respons as $detail){
			echo '<li>
					<span class="numeric">'.$i.'</span> 
					<span class="name-prod">'.$detail['name'].'</span> 
					<span>'.$detail['qnt'].' piéce</span>
					<span>'.$detail['buy'].'.00DA</span>
					<span>'.$detail['price'].'.00DA</span>
				  </li>';
			$i++;
		}	
	echo '</ul>';
?>