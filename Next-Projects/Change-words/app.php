<?php 
	/* include the all fills */
	include_once 'inc/header.php';
?>

<!DOCTYPE html>
<html>
<head>
	<title> Word Changer </title>
	<link rel="stylesheet" type="text/css" href="">
</head>
<body>
	<div class="form">
		<h1>CHANGE THE WORD</h1>
		<form action="controller/upload.php" method="post" enctype="multipart/from-data" class="words">
			<div class="form-group">
              <div class="form-label-group">
                <input type="text" id="file-link" name="pathe" class="form-control" placeholder="Put The File Link Here" required="required" autofocus="autofocus">
                <label for="inputEmail">File link</label>
              </div>
            </div>

            <div class="form-group">
              <div class="form-label-group">
                <input type="text" id="file-link" name="old-word" class="form-control" placeholder="Put The old word" required="required" autofocus="autofocus">
                <label for="inputEmail">Old Word</label>
              </div>
            </div>

            <div class="form-group">
              <div class="form-label-group">
                <input type="text" id="file-link" name="pathe" class="form-control" placeholder="Put The new word" required="required" autofocus="autofocus">
                <label for="inputEmail">New Word</label>
              </div>
            </div>
			<input type="text" name="">
			<input type="text" name="old-word">
			<input type="text" name="new-word">
		</form>
	</div>
</body>
</html>