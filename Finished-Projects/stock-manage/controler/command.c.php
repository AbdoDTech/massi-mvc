<?php
ob_start();
include_once '../app/init.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order'])) {
	
	$i = 1;
	$num = $_POST['choose'];
	
	while ($i <= $num) {
		$products[] = $_POST['model'.$i];
		$quants[] = $_POST['quant'.$i];
		$unities[] = $_POST['unitie'.$i];
		$prixs[] = $_POST['prix'.$i];
		$i++;
	}

	/* Set The Info To Class */
	$order->setInput($_POST['client_name'],$_POST['client_num'],$_POST['type'],$_POST['date'],$_POST['choose'],$_POST['tot-pic'],$_POST['tot-prx'], $products, $quants, $_POST['paide'], $_POST['rest'], $_POST['user_id']);

	/* Deal With Info & Insert It To DataBass */
	$result = $order->displayError();
    
    /* if info inserted successful */
    if($result == 1){
		header('location: ../command.php?err=0');
		exit();

	/* If There Is A Probleme */	
	}elseif($result == 0){
		header('location: ../command.php?err=1');
		exit();
	}

}elseif($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['print'])){
	
}elseif(isset($_POST['choos']) && !empty($_POST['choos'])){

	/* Number Of Product */
	$num = $_POST['choos'];
	$i = 1;

	/* Loop The Form */
	while ($i <= $num) {
		/* Select All Products */
		$products = $prod->getAllProduct("WHERE quantity > 0"); ?>

	    <div class="form2" style="padding-top: 20px;" id='<?php echo $i?>'>

	      <!-- Product Select Box -->	
	      <div class="col-md-3" style="float: left;">
	        <label>Model <?php echo $i; ?> :</label>
	        <select name="model<?php echo $i?>" class="form-control model" required="required" data-id='<?php echo $i?>'>
    		    <option>Choisie un Model</option>
        		<?php foreach($products as $product){ ?>
                <option value="<?php echo $product['product_id']; ?>"><?php echo $product['product_name']; ?></option>
        		<?php } ?>
	        </select>
	      </div>

	      <!-- Quantitie Input -->
	      <div class="col-md-3" style="float: left;">
	        <label>Quantitie :</label>
	        <input type="text" name="quant<?php echo $i?>" class="form-control quant" data-id='<?php echo $i?>' required="required">
	      </div>

	      <!-- Price Input -->
	      <div class="col-md-3" style="float: left;">
	        <label>Prix Unitaire :</label>
	        <input type="text" name="unitie<?php echo $i?>" class="form-control unitie" id='unitie'>
	      </div>

	      <!-- Total Price Input -->
	      <div class="col-md-3" style="float: left;">
	        <label>Prix :</label>
	        <input type="text" name="prix<?php echo $i?>" class="form-control prix" data-id='<?php echo $i?>'>
	      </div>
	        
	      <!-- Clear The Float -->  
	      <div style="clear: both;"></div>
	    </div>

	<?php $i++; 

	}

}elseif(isset($_POST['modl']) && !empty($_POST['modl'])) {

	$result = $prod->getProduct($_POST['modl']);
	$result1 = $result['price'];
	echo $result1;

}
