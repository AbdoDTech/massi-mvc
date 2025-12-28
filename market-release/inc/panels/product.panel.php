<div class="caption br br-rd">
	<span class="squar-img">
		<img src="Admin/uplaod/product/<?php echo $prod_info['prod_img'];?>" alt="<?php echo $prod_info['prod_name'].' '.$prod_info['prod_desc']; ?>">
	</span>
</div>
<div class="all-user-info br br-rd">
	<ul>
		<li><span class="title">Nom : </span><span class="cont"><?php echo $prod_info['prod_name']; ?></span></li>
		<li><span class="title">Detail : </span><span class="cont"><?php echo $prod_info['prod_desc']; ?></span></li>
		<li><span class="title">Remise : </span><span class="cont"><?php echo $remise; ?></span></li>
		<li><span class="title">Prix : </span><span class="cont"><?php echo $prod_info['prod_sell']; ?> DA</span></li>
		<li><span class="title">Quantitie Valable :</span><span class="cont"><?php echo $prod_info['prod_quanti']; ?> Piece</span></li>
		<li><span class="title">Categorie :</span><span class="cont"><?php echo $cat_name['cat_name']; ?></span></li>
	</ul>
</div>