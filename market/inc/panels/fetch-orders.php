<?php
foreach($hOrders as $order){ ?>
	<div class="order br br-rd">
		<div class="order-watch">
			<span class="order-cap br br-rd">
				<img class="squar-img" src="Admin/uplaod/product/<?php echo $order['images'][0]; ?>">
				<img class="squar-img" src="Admin/uplaod/product/<?php echo $order['images'][1]; ?>">
				<img class="squar-img" src="Admin/uplaod/product/<?php echo $order['images'][2]; ?>">
			</span>
			<ul class="order-info">
	            <li class="text-left info-ele">Type De Command : <span><?php echo $order['order_type']; ?></span></li>
	            <li class="text-left info-ele">Type De Payement : <span><?php echo $order['payment_type']; ?></span></li>
	            <li class="text-left info-ele">Commander Le : <span><?php echo $order['order_date']; ?></span></li>
	            <li class="text-left info-ele">Livre Le : <span><?php echo $order['delivred_date']; ?></span></li>
	            <li class="text-left info-ele">Livre Par : <span><?php echo $order['admin_name']; ?></span></li>
	            <li class="text-left info-ele">Prix Total : <span><?php echo $order['total_price']; ?></span> DA</li>
	        </ul>
		</div>
        <div class="order-action">
        	<span class="btn btn--green orders--btn order-it" data-id="<?php echo $order['order_id']; ?>">Commander</span>
        	<span class="btn btn--orange orders--btn edit-it" data-id="<?php echo $order['order_id']; ?>">Modifie et Commander</span>
        </div>
	</div>
<?php } ?>