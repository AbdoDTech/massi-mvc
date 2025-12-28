<?php

if(isset($_GET['status']) && is_numeric($_GET['status'])){
	if($_GET['status'] == 0){ ?>

		<div style="margin-top: 200px" class="alert alert-success alert-dismissible container" role="alert">
	        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
	        	<span aria-hidden="true">&times;</span>
	    	</button>
	        <strong>OK :)</strong> Congartulation Vous\'est Inscrives Atendr Notre Apelle Merci .
	        <a href="index.php?action=intermediat" class="massi-btn">Retour Vere Le Site</a>
    	</div>

<?php
	}elseif($_GET['status'] == 1){ ?>

		<div style="margin-top: 200px" class="alert alert-danger alert-dismissible container" role="alert">
	        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
	        	<span aria-hidden="true">&times;</span>
	    	</button>
	        <strong>Error ! :(</strong> Une erreur s\'est produite lors de l\'enregistrement, Veuillez réessayer.
	        <a href="index.php?action=intermediat" class="massi-btn">Retour Vere Le Site</a>
    	</div>

<?php
	}else{
		header('location: index.php');
		exit();
	}
}else{
	header('location: index.php');
	exit();
}