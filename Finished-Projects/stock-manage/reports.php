<?php 
include_once 'inc/header.php'; 
if(!isset($_SESSION['user'])){
  header('location: login.php');
}else{

?>

  <body id="page-top">

    <?php include_once 'inc/navbar.php' ?>

    <div id="wrapper">

      <?php include_once 'inc/sidbar.php' ?>

      <div id="content-wrapper">

        <div class="container-fluid">
          <?php
          $act = isset($_GET['action']) ? $_GET['action'] : 'table';
          if($act == 'table'){ ?>

            <h2 class="text-center">Tablau de Decharge</h2>
            <div class="text-right" style="padding-bottom: 15px;"><a href="decharge.php?action=new-add"><i class="fas fa-fw fa-plus"></i>Ajouter Nouvaue Decharge</a></div>
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Nom de Source</th>                      
                    <th class="text-center">Total</th>                      
                    <th class="text-center">Date</th>
                  <?php if($_SESSION['user']['isAdmin'] == true){ ?>                         
                    <th class="text-center">Ajouter Par</th>                                       
                    <th class="text-center">Suprime</th>
                  <?php } ?> 
                  </tr>
                </thead>
                <tbody>
                <?php
                  $Alldecharge = $desh->getAllDech();
                  $i = 1;
                  foreach ($Alldecharge as $dechrage):
                    $bid = $dechrage['user_add'];
                    $user = $users->getUserById($bid);
                ?>
                    <tr class="text-center">
                      <td><?php echo $i++; ?></td>
                      <td><?php echo $dechrage['source'];?></td>
                      <td><?php echo $dechrage['quantity'];?></td>
                      <td><?php echo $dechrage['date'];?></td>
                    <?php if($_SESSION['user']['isAdmin'] == true){ ?>  
                      <td><?php echo $user['username'];?></td>
                      <td><a href="controler/dechrage.c.php?action=delete&id=<?php echo $dechrage['decharge_id']; ?>" class="confirm btn btn-sm btn-danger btn-sm">Suprime</a></td>
                    <?php } ?>
                    </tr>
                  <?php endforeach;?>
              </tbody>
            </table>
		    </div>
        <!-- /.container-fluid -->

        <!-- Sticky Footer -->
<?php include_once 'inc/footer.php';
}
?>        
