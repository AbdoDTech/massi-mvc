<?php
class Globfunc extends MysqliConnect {
	private $url, $seconds;

	public function RedirectHome($url = null, $secondes = 3) {

		if($url === null) {

			$url = "../index.php";

		} else {

			$url = isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] !== '' ? $_SERVER['HTTP_REFERER'] : '../index.php';
		}

		header("refresh:$secondes; url=$url");

		exit();

	
	}
}