<nav class="nav-bar" id="nav-bar">
	<ul class="nav-links head-container fx sb br-rd">
	<?php
	$size = sizeof($nav_categories);
	if($size <= 9){
		foreach($nav_categories as $cat){
		    $condition = "WHERE cat_father = ".$cat['cat_id'];
		    $sous_cats = $category->selectCategorys('*', $condition); ?>
			<li class="nrm-link">
			    <a href="category.php?cat=<?php echo $cat['cat_id'];?>"><?php echo $cat['cat_name'];?>
				  <i class="fa fa-caret-down fa-md"></i>
				</a>
				<ul class="drop-list br-rd"><?php 
        			foreach($sous_cats as $scat){
        			    echo '<a href="category.php?cat='.$cat['cat_id'].'&sous='.$scat['cat_id'].'"> 
        			            <li class="list-item">'.$scat['cat_name'].'</li>
        			          </a>';
        			} ?>
			    </ul>
			</li><?php
		}	
	}elseif($size > 9){
		for ($i=0; $i < 8; $i++) {
		    $condition = "WHERE cat_father = ".$nav_categories[$i]['cat_id'];
		    $sous_cats = $category->selectCategorys('*', $condition); ?>
			<li class="nrm-link">
			    <a href="category.php?cat=<?php echo $nav_categories[$i]['cat_id'];?>">
			        <?php echo $nav_categories[$i]['cat_name'];?>
				    <i class="fa fa-caret-down fa-md"></i>
				</a>
				<ul class="drop-list br-rd"><?php 
        			foreach($sous_cats as $scat){
        			    echo '<a href="category.php?cat='.$nav_categories[$i]['cat_id'].'&sous='.$scat['cat_id'].'"> 
        			            <li class="list-item">'.$scat['cat_name'].'</li>
        			          </a>';
        			} ?>
			    </ul>
			</li><?php
		} ?>
		<li id="drop-cat">Plus <i class="fa fa-caret-down fa-md"></i>
			<ul class="drop-list br-rd"> 
			<?php for ($i=8; $i < $size; $i++) { 
				echo '<a href="category.php?cat='.$nav_categories[$i]['cat_id'].'"><li>'.$nav_categories[$i]['cat_name'].'</li></a>';
			} ?> 
			</ul>
		</li>
		
	<?php } ?>
	</ul>
</nav>