<?php 	

$pagetitle = "Home Page";

include 'init.php';	

	echo '<div class="container">';	

		echo '<div class="row home-item">';

			foreach(getAll('items') as $item) {

				echo '<div class="col-sm-6 col-md-4">';

					echo '<div class="thumbnail item-box">';

						echo '<span class="price-tag">$' . $item['Price'] . '</span>';

						echo '<img class="img-responsive" src="avatar2.png" alt="image" />';

						echo '<div class="caption">';

							echo '<h3> <a href="items.php?itemid=' . $item['item_ID'] . '">' . $item['Name'] . '</a></h3>';

							echo '<p class="item-para">' . $item['Description'] . '</p>';

						echo '</div>';

					echo '</div>';

				echo '</div>';

			}

		echo '</div>';

	echo '</div>';
	
	include $tpl . 'footer.php';