<?php
$id = 2;
$categorys = $cate->selectAllCat($id); 
?>
<!-- Cherche Imobilier Form -->  
    <h3 class="text-center" style="padding-bottom: 20px;padding-top: 20px;margin: 0">Client <?php echo $i ?></h3>

    <div class="col-md-3" style="float: left;padding-top: 20px">
      <label>Nom et PrèNom :*</label>
      <input type="hidden" name="father_cat" value="2">
      <input type="text" name="name<?php echo $i ?>" class="form-control" required="required">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Adresse :*</label>
      <input type="text" name="adrress<?php echo $i ?>" class="form-control" id="client" required="required">
    </div>
    
    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Numero Tel:</label>
      <input type="number" name="number<?php echo $i ?>" class="form-control" id="client_num">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Action :</label>
      <select name="action<?php echo $i ?>" id="type" class="form-control" required="required">
        <option value="1">Vent</option>
        <option value="2">Location</option>
      </select>
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Category :</label>
      <select name="cat<?php echo $i ?>" class="form-control" required="required">
        <option value="1">Chois....</option>
        <?php 
          foreach($categorys as $cat){
            echo '<option value="' . $cat['cat_id'] . '">'. $cat['cat_name'] .'</option>';
          }
        ?>

      </select>
    </div> 

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Surface :</label>
      <input type="number" name="surface<?php echo $i ?>" class="form-control" required="required">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Nomber Des Chambr :</label>
      <input type="number" name="chambr<?php echo $i ?>" class="form-control">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Status Du Contrat :</label>
      <select name="contrat<?php echo $i ?>" id="type" class="form-control" required="required">
        <option value="1">Bien</option>
        <option value="2">Male</option>
      </select>
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Dure :</label>
      <input type="number" name="dure<?php echo $i ?>" class="form-control" required="required">
    </div>

    <div style="clear: both;padding-bottom: 40px"></div>
