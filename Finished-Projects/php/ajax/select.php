<?php

	include 'connect.php';

    $stmt = $con->prepare("SELECT * FROM users");

    $stmt->execute();

    $rows = $stmt->fetchAll();

    foreach($rows as $row) {

	    echo '<tr>';
	      echo '<th scope="row">' . $row['id'] . '</th>';
	      echo '<td>' . $row['UserName'] . '</td>';
	      echo '<td>' . $row['password'] . '</td>';
	      echo '<td>' . $row['Email'] . '</td>';
	      echo '<td>';
	      echo '<button onclick="return deleteMember(' . $row['id'] . ');" class="btn btn-danger" >Delete</button>';
	      echo '<a href="sample.php?edi=' . $row['id'] . '" class="btn btn-success">Edite</a>';
	      echo '</td>';
	    echo '</tr>';
	    
    }

?>