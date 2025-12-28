<?php

	$pagetitle = "categories";

	include 'init.php';

		$ctname= isset($_GET['ctname']) ? $_GET['ctname'] : '';

		echo '<div class="container"><h1 class="text-center">' . $ctname . '</h1>';

			$itemid = isset($_GET['itemid']) && is_numeric($_GET['itemid']) ? intval($_GET['itemid']) : 0;	 

			echo '<div class="row">';

				foreach(getitem('Cat_ID', 'item_ID', $itemid) as $item) {

					echo '<div class="col-sm-6 col-md-4">';

						echo '<div class="thumbnail item-box">';

							echo '<span class="price-tag">$' . $item['Price'] . '</span>';

							echo '<img class="img-responsive" src="avatar2.png" alt="image" />';

							echo '<div class="caption">';

								echo '<h3> <a href="items.php?itemid=' . $item['item_ID'] . '">' . $item['Name'] . '</a></h3>';

								echo '<p>' . $item['Description'] . '</p>';

							echo '</div>';

						echo '</div>';

					echo '</div>';

				}

			echo '</div>';

		echo '</div>';

	include $tpl . 'footer.php';
