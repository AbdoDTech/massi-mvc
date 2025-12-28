<?php
include_once '../app/init.php';
$id = 1;
$categorys = $cate->selectAllCat($id); ?>

<!-- Cherche Imobilier Form -->

<form action="controller/berau-register.c.php" method="POST">
  <h4 class="text-center" style="padding-top: 25px;padding-bottom: 15px;border-bottom: 1px solid #797979">Cherchie Mobilier</h4>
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
      <select name="action" id="type" class="form-control" required="required">
        <option value="1">Achter</option>
        <option value="2">Location</option>
      </select>
    </div>

    <div class="col-md-3" style="float: left;padding-top: 30px;">
      <label>Category :*</label>
      <select name="cat" id="type" class="form-control" required="required">
        <option value="1">Chois....</option>
        <?php 
          foreach($categorys as $cat){
            echo '<option value="' . $cat['cat_id'] . '">'. $cat['cat_name'] .'</option>';
          }
        ?>

      </select>
    </div> 
    <div class="col-md-3" style="float: left;padding-top: 30px;">
      <label>Type :</label>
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
      <label>Année :</label>
      <input type="number" name="année" class="form-control" required="required">
    </div>

    <div class="col-md-3" style="float: left;padding-top: 30px;">
      <label>Photo Talon De Versement :</label>
      <input type="file" name="versment" class="form-control">
    </div>

    <div class="col-md-3 offset-md-9" style="float: left;padding-top: 48px;">
      <input type="submit" name="cherche_mobil" class="btn-massi">
    </div>

    <div style="clear: both;"></div>
</form>