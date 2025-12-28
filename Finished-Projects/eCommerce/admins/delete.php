<?php 

include 'init.php';


	$itemid = isset($_GET['itemid']) && is_numeric($_GET['itemid']) ? intval($_GET['itemid']) : 0;

	$table = isset($_GET['table']) && is_numeric($_GET['table']) ? intval($_GET['table']) : 0;

	$chek = checkItems('Item_ID', 'items', $itemid);

	if($chek > 0) {

		$stmt = $con->prepare("DELETE FROM $table WHERE item_ID = :zitem");
		$stmt->bindParam("zitem", $itemid); 
		$stmt->execute();					

	}

?>

