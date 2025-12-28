<div class="all-cat-info dark-shad">
	<ul>
		<li><span class="title">Email :</span><?php echo $cliente['email'] . ' <span class="title t-right"> Numero :</span> 0' . $cliente['phone_num']; ?></li>
		<li><span class="title">Adress : </span><?php echo $cliente['adress'];?></li>
		<li><span class="title">Etat : </span><?php echo $order_info['status'];?></li>
		<li><span class="title">Type De Livraison :</span><?php echo $order_info['order_type']; ?></li>
		<li><span class="title">Date D'command :</span><?php echo $order_info['order_date']; ?></li>
		<li><span class="title">Date De Livraison :</span><?php echo $d_date; ?></li>
		<li><span class="title">Method De Payement :</span><?php echo $order_info['payment_type']; ?></li>
		<li class="more">
			<span class="title">Prix Total :</span>
			<?php echo $order_info['total_price']; ?>.00 DA
			<i class="fa fa-caret-down fa-2x colored"></i>
		</li>
		<ul id="detaile">
			<li><span>Nom De Produit</span> <span>Prix</span> <span>CodeBar</span> <span>Quantitie</span></li>
			<?php 
			foreach ($order_detaile as $detaile){
				$produit = $product->selectProduct($detaile['prod_id']);
				echo '<li>
						<span>'.$produit['prod_name'].' '.$produit['prod_desc'].'</span> 
						<span>'.$produit['prod_sell'].'.00 DA</span>
						<span>'.$produit['prod_cod'].'</span>
						<span>'.$detaile['prod_quant'].' Piece</span>
					  </li>';
			} ?>	
		</ul>
	</ul>
	<div class="order-action-block">
		<?php
		if($cliente['status'] == 2) {
			echo '<div class="err-msg">
					<span class="close">Attontion Ce Client et Signaler <i class="fa fa-close fa-lg colored"></i></span>
				  </div>';
		} 
		if($_SESSION['admin']['position'] === 'boss' || $_SESSION['admin']['position'] === 'admin'){	
			if($order_info['status'] == 'Nouveau'){ 
				echo '<span class="btn btn--red order-action" data-action="refuse" data-id="'.$order_info['order_id'].'">Refuse</span>
					  <span class="btn btn--green order-action" data-action="validat" data-id="'.$order_info['order_id'].'">Valider</span>';
			}elseif($order_info['status'] == 'En Attente' || $order_info['status'] == 'Envoyé'){
				echo '<span class="btn btn--red order-action" data-action="cancel" data-id="'.$order_info['order_id'].'">Annuler</span>
					  <span class="btn btn--green order-action" data-action="report" data-id="'.$order_info['order_id'].'">Annuler Et Signaler</span>';
			}
		}
		?>
		<div id="action-result"></div>
	</div>
</div>