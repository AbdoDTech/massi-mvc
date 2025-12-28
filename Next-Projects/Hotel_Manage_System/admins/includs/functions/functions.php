<?php 

function getRooms($where, $value) {

	global $con;

	$stmt = $con->prepare("SELECT * FROM rooms $where");

	$stmt->execute(array($value));

	$rows = $stmt->fetchAll();

	return $rows;

}