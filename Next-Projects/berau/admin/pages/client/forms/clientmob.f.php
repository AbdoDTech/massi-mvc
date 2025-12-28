<?php
/* Category Id */
$id = 1;
$categorys = $cate->selectAllCat($id); ?>

<!-- Cherche Imobilier Form -->
    <h3 class="text-center" style="padding-bottom: 20px;padding-top: 20px;margin: 0">Client <?php echo $i ?></h3>

    <div class="col-md-3" style="float: left;padding-top: 20px">
      <label>Nom et PrèNom :*</label>
      <input type="hidden" name="father_cat" value="1">
      <input type="text" name="name<?php echo $i ?>" class="form-control" required="required">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Adresse :*</label>
      <input type="text" name="adrress<?php echo $i ?>" class="form-control" id="client" required="required">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Numero :*</label>
      <input type="number" name="number<?php echo $i ?>" class="form-control" id="client_num">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Action :*</label>
      <select name="action<?php echo $i ?>" id="type" class="form-control" required="required">
        <option value="1">Achter</option>
        <option value="2">Location</option>
      </select>
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Category :*</label>
      <select name="cat<?php echo $i ?>" id="type" class="form-control" required="required">
        <option value="1">Chois....</option>
        <?php 
          foreach($categorys as $cat){
            echo '<option value="' . $cat['cat_id'] . '">'. $cat['cat_name'] .'</option>';
          }
        ?>

      </select>
    </div> 
    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>La Marque :</label>
      <input type="text" name="type<?php echo $i ?>" class="form-control" required="required">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Model :</label>
      <input type="text" name="model<?php echo $i ?>" class="form-control" required="required">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Capacitie :</label>
      <input type="number" name="capacitie<?php echo $i ?>" value="0" class="form-control" required="required">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Number De chesse :</label>
      <input type="number" name="chesse<?php echo $i ?>" class="form-control" value="0">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Année :</label>
      <input type="number" name="année<?php echo $i ?>" class="form-control" required="required" value="0">
    </div>

    <div style="clear: both;padding-bottom: 40px"></div>
