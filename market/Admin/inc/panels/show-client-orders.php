<?php
if($client_order['status'] == 1){ 
	echo '<ul id="orders">
		<li>
			<span>Numero</span> 
			<span>Type</span> 
			<span>Statut</span> 
			<span>Commander</span> 
			<span>Livrer</span> 
			<span>Prix</span>
		</li>';
		foreach ($client_order['content'] as $order){
			echo '<li>
					<span>' . $order['order_id'] . '</span> 
					<span>' . $order['order_type'] . '</span>
					<span>' . $order['status'] . '</span>
					<span>' . $order['order_date'] . '</span>
					<span>' . $order['delivred_date'] . '</span>
					<span>' . $order['total_price'] . '.00DA</span>
				  </li>';
		}	
	echo '</ul>';
}else {
	echo 'il n\'y a pas d\'command pour montrer';
} ?>