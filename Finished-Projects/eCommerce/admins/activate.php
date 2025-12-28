<?php
	include 'init.php';

	$itemid = isset($_GET['itemid']) && is_numeric($_GET['itemid']) ? intval($_GET['itemid']) : 0;

	$chek = checkItems('Item_ID', 'items', $itemid);

	if($chek > 0) {

		$stmt = $con->prepare("UPDATE items SET Aprove = 1 WHERE item_ID = ?");
		 
		$stmt->execute(array($itemid));				

	

		$stmt = $con->prepare("SELECT items.*, categories.Name AS cat_name, users.UserName FROM items
			  
									   INNER JOIN categories ON categories.ID = items.Cat_ID
									   		
									   INNER JOIN users ON users.UserID = items.Member_ID");
									   		
				$stmt->execute();
				$item = $stmt->fetchAll();		

		echo '<tr id="thisisme">';
			echo '<td>' . $item['item_ID'] . '</td>';
			echo '<td>' . $item['Name'] . '</td>';
			echo '<td>' . $item['Description'] . '</td>';
			echo '<td>$' . $item['Price'] . '</td>';
			echo '<td>' . $item['Country_Made'] . '</td>';
			echo '<td>' . $item['cat_name'] . '</td>';
			echo '<td>' . $item['UserName'] . '</td>';
			echo '<td>' . $item['Status'] . '</td>';
			echo '<td>' . $item['Rating'] . '</td>';
			echo '<td>' . $item['Create_Date'] . '</td>';
			echo '<td>
				<a href="items.php?action=edit&itemid=' . $item['item_ID'] . '" class="btn btn-success">Edite</a>
				<button class="btn btn-danger confirm" onclick="return dleteThis(' . $item['item_ID'] . ');">Delete </button>';

				if($item['Aprove'] == 0) {

				echo '<button class="btn btn-primary" onclick="return activeThis(' . $item['item_ID'] . ', "items");">Activate </button>';

				}

			echo '</td>';
		echo '</tr>';

	}

?>