<?php
include_once '../app/init.php';
$id = 1;
$categorys = $cate->selectAllCat($id); ?>
 
<!-- Cherche Imobilier Form -->

<form action="controller/berau-register.c.php" method="POST">
  <h4 class="text-center" style="padding-top: 25px;padding-bottom: 15px;border-bottom: 1px solid #797979">Offre Mobilier</h4>
  <div class="form1 text-left" id="form1">
    <div class="col-md-3" style="float: left;padding-top: 20px">
      <label>Nom et PrèNom :*</label>
      <input type="hidden" name="categ" value="1">
      <input type="text" name="name" class="form-control" required="required">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Adresse :*</label>
      <input type="text" name="adrress" class="form-control" id="client" required="required">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Numero :*</label>
      <input type="number" name="number" class="form-control" id="client_num">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 20px;">
      <label>Action :*</label>
      <select name="action" class="form-control" required="required">
        <option value="1">Vent</option>
        <option value="2">Location</option>
      </select>
    </div>

    <div class="col-md-3" style="float: left;padding-top: 30px;">
      <label>Category :*</label>
      <select name="cat" class="form-control" required="required">
        <option value="1">Chois....</option>
        <?php 
          foreach($categorys as $cat){
            echo '<option value="' . $cat['cat_id'] . '">'. $cat['cat_name'] .'</option>';
          }
        ?>

      </select>
    </div> 
    <div class="col-md-3" style="float: left;padding-top: 30px;">
      <label>Type :*</label>
      <input type="text" name="typee" class="form-control" required="required">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 30px;">
      <label>Model :</label>
      <input type="text" name="model" class="form-control" required="required">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 30px;">
      <label>Capacitie :</label>
      <input type="number" name="capacitie" class="form-control" required="required">
    </div>
    <div style="clear: both;"></div>

    <div class="col-md-3" style="float: left;padding-top: 30px;">
      <label>Number De chesse :</label>
      <input type="number" name="chesse" class="form-control">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 30px;">
      <label>Année :*</label>
      <input type="number" name="année" class="form-control" required="required">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 30px;">
      <label>Poid :</label>
      <input type="number" name="poid" class="form-control"">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 30px;">
      <label>Photo De Materiel :*</label>
      <input type="file" name="matrl" class="form-control" style="height: 38px">
    </div>

    <div class="col-md-3 offset-md-9" style="float: left;padding-top: 38px;">
      <input type="submit" name="offre_mobil" class="btn-massi">
    </div>

    <div style="clear: both;"></div>
</form>