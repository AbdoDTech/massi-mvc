<div class="product-hor fx fs shadow br-rd">
	<div class="prod-img">
		<img src="Admin/uplaod/product/<?php echo $prod_info['prod_img'];?>" class="res-img" alt="<?php echo $prod_info['prod_name'].' '.$prod_info['prod_desc']; ?>">
	</div>
	<ul class="product-info text-left">
		<li class="fx sb"><span class="title">Nom : </span><span class="desc"><?php echo $prod_info['prod_name']; ?></span></li>
		<li class="fx sb"><span class="title">Detail : </span><span class="desc"><?php echo $prod_info['prod_desc']; ?></span></li>
		<li class="fx sb"><span class="title">Remise : </span><span class="desc">-<?php echo $remise; ?></span></li>
		<li class="fx sb"><span class="title">Prix : </span><span class="desc"><?php echo $prod_info['prod_sell']; ?> DA</span></li>
		<li class="fx sb"><span class="title">Quantitie Valable :</span><span class="desc"><?php echo $prod_info['prod_quanti']; ?> Piece</span></li>
		<li class="fx sb"><span class="title">Categorie :</span><span class="desc"><?php echo $cat_name['cat_name']; ?></span></li>
		<li class="fx sb">
			<span class="qnt-inpt">
				<i class="fa fa-minus"></i>
				<input type="text" value="1" data-id="<?php echo $prod_info['prod_id']; ?>">
				<i class="fa fa-plus"></i>
			</span>
			<span class="btn btn-main"> Ajouter au panier </span>
			<span class="btn btn-red"> Ajouter au wish-list </span>
		</li>
	</ul>
</div>