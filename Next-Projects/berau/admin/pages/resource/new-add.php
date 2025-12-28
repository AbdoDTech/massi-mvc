<?php
$reply = isset($_GET['reply']) && $_GET['reply'] = 0 ? 'success' : 'danger';
?>

<div class="container-fluid">

  <h2 class="page-header text-center"><i class="fa fa-plus fa-fw fa-lg"></i>Ajouter Neveau Resource</h2>

  <div class="reply"></div>
  
  <form action="controller/resource.c.php" method="post">

    <!-- Category Select Box -->
    <div class="col-md-6" style="float: left;padding-top: 20px;">
      <label>Category :</label>
      <select name="cate" class="form-control" required="required" id="resource-choise">
        <option value="mob">Mobilier</option>
        <option value="imo">Imobilier</option>
      </select>
    </div>

    <!-- Number Of Resource Input -->
    <div class="col-md-6" style="float: left;padding-top: 20px;">
      <label>Number De Client :</label>
      <input type="number" name="client-number" class="form-control" id="resource-number">
    </div>

    <div style="clear: both"></div>

    <div id="resource-result" style="display: none;background-color: #f8f8f8;border: 1px solid #e8e8e8;padding: 0 20px;margin-top: 15px">
      
    </div>
      
      <!-- Form Of New-Add Submit Button -->
    <div class="row" style="padding: 15px">
      <div class="col-md-6"></div>
      <div class="col-md-6">
        <input type="submit" name="inside-add" class="btn-massi">
      </div>
    </div>

  </form>

</div>