<?php

$father = $category_info['cat_father'] == 0 ? 'Pas De Parent' : $category->selectCategory($category_info['cat_father'])['cat_name'];
$condition = ' WHERE cat_father = ' . $category_info['cat_id'] . '';
$children = $category->selectCatChildren($condition);
$level = $category_info['cat_level'] == 0 ? 'Categorie' : 'Sous Categorie';
?>

<div class="all-cat-info dark-shad">
	<ul>

		<li><span class="title">Nom d'categorie :</span><?php echo $category_info['cat_name']; ?></li>
		<li><span class="title">Description:</span><?php echo $category_info['cat_description']; ?></li>
		<li><span class="title">level :</span><?php echo $level; ?></li>
		<li>
			<span class="title">Nom De Pere:</span>
			<?php echo $father; ?>
		</li>
		<li>
			<span class="title">Total des Sous Categorie :</span>
			<?php echo $children; ?> Categorie
		</li>

	</ul>
</div>