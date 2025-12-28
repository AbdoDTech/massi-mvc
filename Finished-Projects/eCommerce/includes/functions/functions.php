<?php 

function getAll($table) {

	global $con;

	$stmt = $con->prepare("SELECT * FROM $table");

	$stmt->execute();

	$rows = $stmt->fetchAll();

	return $rows;


}

function chekUserStat($user) {

	global $con;

	$stmt = $con->prepare("SELECT UserName, Regstatus FROM users WHERE UserName = ? AND Regstatus = 0");

	$stmt->execute(array($user ));
	
	$status = $stmt->rowCount();

	return $status;

}


function getCat($select, $table, $order) {

	global $con;

	$stmt = $con->prepare("SELECT $select FROM $table WHERE parent = 0 ORDER BY $order");

	$stmt->execute();

	$rows = $stmt->fetchAll();

	return $rows;


}


function getitem($where, $order, $itemid) {

	global $con;

	$stmt = $con->prepare("SELECT * FROM items WHERE $where = ? ORDER BY $order");

	$stmt->execute(array($itemid ));

	$rows = $stmt->fetchAll();

	return $rows;


}


/*
** Echo the Title Of The Page v1.0
**
*/

function getTitle() {

	global $pagetitle ;

	if (isset($pagetitle)) {

		echo $pagetitle;

	} else {

		echo 'helo';

	}

}

	/*
		Redrict Function v1.0
	*/

	function redrictHome($theMsg, $url = null, $secondes = 3) {

		if($url === null) {

			$url = "index.php";

		} else {

			$url = isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] !== '' ? $_SERVER['HTTP_REFERER'] : 'index.php';
		}

		echo $theMsg;

		echo "<div class='text-center alert alert-success'> You Will Be Redricted To Other Page </div>";

		header("refresh:$secondes; url=$url");

		exit();

	}


	// Chek Items Function v 1.1

	function checkItems($select, $from, $value) {

		global $con;

		$statmente = $con->prepare("SELECT $select FROM $from WHERE $select = ?");

		$statmente->execute(array($value));

		$count = $statmente->rowCount();

		return $count;

	}


// Count Members Function v 1.0

function countMembers($item, $table) {

	global $con;

	$stmt = $con->prepare("SELECT COUNT($item) FROM $table");

	$stmt->execute();

	return $stmt->fetchColumn();

}

function getLatest($select, $table, $order, $limit = 5, $sort = 'DESC') {

	global $con;

	$stmt = $con->prepare("SELECT $select FROM $table ORDER BY $order $sort LIMIT $limit");

	$stmt->execute();

	$row = $stmt->fetchAll();

	return $row;


}

