<?php
$reply = isset($_GET['reply']) && $_GET['reply'] = 0 ? 'success' : 'danger';
?>

<div class="container-fluid">

  <h2 class="page-header text-center"><i class="fa fa-plus fa-fw fa-lg"></i>Ajouter Neveau Categorie :)</h2>

  <div class="reply"></div>
  
  <form action="controller/category.c.php" method="post">

    <!-- Name Of Category -->
    <div class="col-md-6" style="padding-top: 20px;">
      <label>Nom De Categorie :</label>
      <input type="text" name="cat_name" class="form-control">
    </div>

    <!-- Category Select Box -->
    <div class="col-md-6" style="padding-top: 20px;">
      <label>Role :</label>
      <select name="role" class="form-control" required="required">
        <option>Selectioner Un Role</option>
        <option value="0">Parent</option>
        <option value="1">Enfant</option>
      </select>
    </div>

    <!-- Number Of Client Input -->
    <div class="col-md-6" style="padding-top: 20px;">
      <label>Parent :</label>
      <select name="parent" class="form-control">
      	<option>Selection Le Parent</option>
      	<?php 
      	$pretns = $cate->getCategoryParent(); 
      	foreach ($pretns as $parent) {
      		
      		echo '<option value="' .$parent['cat_id']. '">' .$parent['cat_name']. '</option>';
      		
      	}
      	?>
      </select>
    </div>
      
      <!-- Form Of New-Add Submit Button -->
    <div>
      <div class="col-md-6" style="margin-top: 25px">
        <input type="submit" name="new-add" class="btn-massi">
      </div>
    </div>

  </form>

</div>