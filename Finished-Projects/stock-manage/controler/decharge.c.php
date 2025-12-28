<?php
include_once '../app/init.php';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['decharge'])){
	$i = 1;
	$num = $_POST['mrq'];
	while ($i <= $num) {
		$marqu[] 	= $_POST['nom_marque'.$i];
		$n_model[] 	= $_POST['n_model'.$i];
		$x = 1;	
		while ($x <= $_POST['n_model'.$i]) {
			$model_n[] 	= $_POST['model_name'.$x.$i];
			$quants[] 	= $_POST['quanti'.$x.$i];
			$prix[] 	= $_POST['prixi'.$x.$i];
			$x++;
		}
		$i++;
	}	
	$desh->setInput($_POST['mrq'], $_POST['tqnt'], $_POST['date'], $marqu, $n_model, $model_n, $quants, $prix, $_POST['user_id'], $_POST['source'], $_POST['Pèyie'], $_POST['Reste']);
	$result = $desh->displayError();
	if($result == 1){
		header('location: ../decharge.php?action=new-add&err=1');
	}elseif($result == 0){
		header('location: ../decharge.php?action=new-add&err=0');
	}
}elseif(isset($_POST['marqa'])){
	$num = $_POST['marqa'];
	$i = 1;
	$Allbrands = $brand->getAllBrands();
	while ($i <= $num) { ?>
        <div class="form2" style="padding-top: -5px;">
          <div class="col-md-3" style="float: left;">
            <label>Nom de Marque <?php echo $i;?> :</label>
            <input type="text" name="nom_marque<?php echo $i;?>" class="form-control" id="nom_marque" required="required">
          </div>
          <div class="col-md-3" style="float: left;">
            <label>Number de Model :</label>
            <input type="text" name="n_model<?php echo $i;?>" class="form-control n_p" id="n_model" data-id="<?php echo $i;?>" required="required">
          </div>
            
          <div style="clear: both;"></div>
        </div>
        <div id="s_result<?php echo $i;?>" class="father" data-id="<?php echo $i;?>">
        	
        </div>  
        <hr>
	<?php $i++; }	
}elseif(isset($_POST['nmarqa'])){ 
	$num = $_POST['nmarqa'];
	$x = 1;
	while ($x <= $num) {
	?>
	    <div class="form2" style="padding-top: 20px;">
	      <div class="col-md-3 offset-md-1" style="float: left;">
	        <label>Nom de Model <?php echo $x;?> :</label>
	        <input type="text" name="model_name<?php echo $x;?>" class="form-control lit" required="required">
	      </div>
	      <div class="col-md-3" style="float: left;">
	        <label>Quantitie :</label>
	        <input type="text" name="quanti<?php echo $x;?>" class="form-control quant lit" required="required">
	      </div>
	      <div class="col-md-3" style="float: left;">
	        <label>Prix :</label>
	        <input type="text" name="prixi<?php echo $x;?>" class="form-control prixi lit" required="required">
	      </div>
	        
	      <div style="clear: both;"></div>
	    </div> 
	<?php $x++; }	  
} ?>