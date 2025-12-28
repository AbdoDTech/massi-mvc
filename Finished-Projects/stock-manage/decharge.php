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
                    <th class="text-center">Quantitie</th>                      
                    <th class="text-center">Date</th>                      
                    <th class="text-center">Payé</th>                      
                    <th class="text-center">Le Reste</th>
                  <?php if($_SESSION['user']['isAdmin'] == true){ ?>                         
                    <th class="text-center">Ajouter Par</th>                                       
                    <th class="text-center">Suprime</th>
                  <?php } ?> 
                  </tr>
                </thead>
                <tbody>
                <?php
                  $Alldecharge = $desh->getAllDech("ORDER BY `date` DESC LIMIT $start_from , ".PERPAGE."");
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
                      <td><?php echo $dechrage['paid'];?>.00DA</td>
                      <td><?php echo $dechrage['rest'];?>.00DA</td>
                    <?php if($_SESSION['user']['isAdmin'] == true){ ?>  
                      <td><?php echo $user['username'];?></td>
                      <td><a href="controler/dechrage.c.php?action=delete&id=<?php echo $dechrage['decharge_id']; ?>" class="confirm btn btn-sm btn-danger btn-sm">Suprime</a></td>
                    <?php } ?>
                    </tr>
                <?php endforeach;?>
                </tbody>
              </table>
                <div style="clear: both;"></div>
                <?php $totle = $pages->totalPage('decharge_id', 'decharge', null, PERPAGE);?>
                <nav aria-label="..." class="text-center" style="display: block;width: 100%">
                  <ul class="pagination justify-content-center">
                      <?php
                          for($i = 1; $i <= $totle; $i++):
                            $stat = ($i == $page ? 'active' : NULL);
                      ?>
                      <li class="page-item <?php echo $stat; ?>">
                        <a class="page-link" href="decharge.php?page=<?php echo $i ?>" tabindex="-1"><?php echo $i ?><span class="sr-only">(current)</span></a>
                      </li>
                      <?php endfor; ?>
                  </ul>
                </nav>
            </div>
          <?php
          }elseif($act == 'new-add'){
            if(isset($_GET['err'])){
                $val = $_GET['err'];
                $info = $_GET['err'] == 0 ? 'success' : 'danger';
                $texts = '';
                switch ($val) {
                    case '0':
                        $texts = 'Commande Enregestrie';
                        break;
                    case '1':
                        $texts = 'Error de quoi ?';
                        break; }?>

                <div class="col-sm-12 main" style="padding: 0">
                    <div class="alert alert-<?php echo $info; ?> alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                        <strong><?php echo $texts; ?> </strong>
                    </div>
                </div>

            <?php } ?>
            <h2 class="text-center">Commande</h2>
            <form action="controler/decharge.c.php" method="POST" 
                  style="padding: 20px;
                         border: 1px solid #aaa;
                         border-radius: 4px;
                         background-color: #f9f9f9;
                         overflow: hidden;height: 100%;
                         margin-bottom: 50px;">
              <!-- First Form -->           
              <div class="form1" id="form1">

                <div class="col-md-3" style="float: left;">
                  <label>Nom de Source :</label>
                  <input type="text" name="source" class="form-control">
                </div>

                <div class="col-md-3" style="float: left;">
                  <label>Nomber de Marque :</label>
                  <input type="hidden" name="user_id" value="<?php echo $_SESSION['user']['id']; ?>">
                  <input type="text" name="mrq" class="form-control" id="mrq" required="required">
                </div>

                <div class="col-md-3" style="float: left;">
                  <label>Total de Quantitie :</label>
                  <input type="text" name="tqnt" value="0" class="form-control" id="tqnt">
                </div>

                <div class="col-md-3" style="float: left;">
                  <label>Date :</label>
                  <input type="date" name="date" class="form-control" id="date" required="required">
                </div>
                <div style="clear: both;"></div>
              </div> 
              <hr>
              <!-- Second Form -->
              <div id="f_result">
                
              </div>

              <div class="total" style="margin-top: 15px">
                <div class="col-md-3 offset-md-3" style="float: left;">
                  <label>Pèyie :</label>
                  <input type="text" class="form-control " name="Pèyie" id="tot-pic">
                </div>
                <div class="col-md-3 offset-md-3" style="float: left;">
                  <label>Reste :</label>
                  <input type="text" class="form-control" name="Reste" id="tot-prx">
                </div>
                <div style="clear: both;"></div>
                <hr>
              </div>
              
              <div class="sub">
                <div class="col-md-3 offset-md-9 submit">
                  <input type="submit" name="decharge" value="Valider" class="btn btn-success btn-block" style="margin-top: 40px">
                </div>
              </div>    
            </form>
          <?php
          }else{ 
            header('location: index.php');
          } ?>
        
        </div>
        <!-- /.container-fluid -->

        <!-- Sticky Footer -->
<?php include_once 'inc/footer.php';
}
?> 