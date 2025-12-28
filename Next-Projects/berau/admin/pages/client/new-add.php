<?php
$reply = isset($_GET['reply']) && $_GET['reply'] = 0 ? 'success' : 'danger';
?>

<div class="container-fluid">

  <h2 class="page-header text-center"><i class="fa fa-plus fa-fw fa-lg"></i>Ajouter Neveau Client :)</h2>

  <div class="reply"></div>
  
  <form action="controller/client.c.php" method="post">

    <!-- Category Select Box -->
    <div class="col-md-6" style="float: left;padding-top: 20px;">
      <label>Category :</label>
      <select name="cate" class="form-control" required="required" id="client-coise">
        <option value="mob">Mobilier</option>
        <option value="imo">Imobilier</option>
      </select>
    </div>

    <!-- Number Of Client Input -->
    <div class="col-md-6" style="float: left;padding-top: 20px;">
      <label>Number De Client :</label>
      <input type="number" name="client-number" class="form-control" id="form-number">
    </div>

    <div style="clear: both"></div>

    <div id="form-result" style="display: none;background-color: #f8f8f8;border: 1px solid #e8e8e8;padding: 0 20px;margin-top: 15px"></div>
      
      <!-- Form Of New-Add Submit Button -->
    <div class="row" style="padding: 15px">
      <div class="col-md-6"></div>
      <div class="col-md-6 offset-md-9">
        <input type="submit" name="inside-add" class="btn-massi">
      </div>
    </div>

  </form>

</div>