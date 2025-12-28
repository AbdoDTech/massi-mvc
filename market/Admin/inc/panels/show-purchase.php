<?php
$stat = $purch['remaining_amount'] == 0 ? 'Payé' : 'Dettes';
?>
<div class="all-cat-info dark-shad">
	<ul>
		<li><span class="title">Numero D'achat :</span><?php echo $purch['purchase_num'];?></li>
		<li><span class="title">Etat :</span><?php echo $stat;?></li>
		<li><span class="title">Montant Payé :</span><?php echo $purch['paid_amount'];?>.00DA</li>
		<li><span class="title">Montant rester :</span><?php echo $purch['remaining_amount'];?>.00DA</li>
		<li><span class="title">Montant Total :</span><?php echo $purch['total_amount'];?>.00DA</li>
		<li><span class="title">Date D'achat :</span><?php echo $purch['purchase_date'];?></li>
		<li><span class="title">Ajouter Par :</span><?php echo $purch['admin'];?></li>
		<li><span class="title">Fourniseur:</span><?php echo $purch['resource'];?></li>
		<li id="show-purchase-detail">
			<span class="title">Detail :</span>Afichie les produit
			<i class="fa fa-caret-down fa-2x colored purchase-dtl" data-id="<?php echo $purch['purchase_id'];?>"></i>
		</li>
		<li id="show-purchase-detail-panel"></li>
	</ul>
</div>