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

            <h2 class="text-center">Tablau de command</h2>
            <div class="text-right" style="padding-bottom: 15px;"><a href="command.php?action=new-add"><i class="fas fa-fw fa-plus"></i>Ajouter Nouvaue Command</a></div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                      <tr>
                        <th class="text-center">#</th>
                        <th class="text-center">Nom de Client</th>
                        <th class="text-center">Numero</th>                      
                        <th class="text-center">Total</th>
                        <th class="text-center">Payé</th>
                        <th class="text-center">Le Reste</th>                       
                        <th class="text-center">Date</th>
                        <th class="text-center">Type De Paiement</th>
                      <?php if($_SESSION['user']['isAdmin'] == true){ ?>                         
                        <th class="text-center">Vendeur</th>
                      <?php } ?>                  
                        <th class="text-center">Suprime</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                        $Allorder = $order->getAllOrder("ORDER BY `reste` DESC LIMIT $start_from , ".PERPAGE."");
                        $i = 1;
                        foreach ($Allorder as $ord):
                            $type = $ord['payment_type'] == 2 ? 'Check' : 'Espece';
                            $bid = $ord['user_id'];
                            $user = $users->getUserById($bid);
                    ?>
                        <tr class="text-center">
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $ord['client_name'];?></td>
                            <td><?php echo $ord['client_contact'];?></td>
                            <td><?php echo $ord['grand_total'];?>.00 DA</td>
                            <td><?php echo $ord['paid'];?>.00 DA</td>
                            <td><?php echo $ord['reste'];?>.00 DA</td>
                            <td><?php echo $ord['order_date'];?></td>
                            <td><?php echo $type;?></td>
                          <?php if($_SESSION['user']['isAdmin'] == true){ ?>  
                            <td><?php echo $user['username'];?></td>
                          <?php } ?>
                            <td><a href="controler/product.c.php?action=delete&id=<?php echo $product['product_id']; ?>" class="confirm btn btn-sm btn-danger btn-sm">Suprime</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <div style="clear: both;"></div>
                <?php $totle = $pages->totalPage('order_id', 'orders', null, PERPAGE);?>
                <nav aria-label="..." class="text-center" style="display: block;width: 100%">
                  <ul class="pagination justify-content-center">
                      <?php
                          for($i = 1; $i <= $totle; $i++):
                            $stat = ($i == $page ? 'active' : NULL);
                      ?>
                      <li class="page-item <?php echo $stat; ?>">
                        <a class="page-link" href="command.php?page=<?php echo $i ?>" tabindex="-1"><?php echo $i ?><span class="sr-only">(current)</span></a>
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
            <form action="controler/command.c.php" method="POST" 
                  style="padding: 20px;
                         border: 1px solid #aaa;
                         border-radius: 4px;
                         background-color: #f9f9f9;
                         overflow: hidden;height: 100%;
                         margin-bottom: 50px;">

              <div class="form1" id="form1">
                <div class="col-md-2" style="float: left;">
                  <label>Nomber Produit :</label>
                  <input type="hidden" name="user_id" value="<?php echo $_SESSION['user']['id']; ?>">
                  <input type="text" name="choose" class="form-control" id="choose" required="required">
                </div>

                <div class="col-md-3" style="float: left;">
                  <label>Nom du Client :</label>
                  <input type="text" name="client_name" class="form-control" id="client" required="required">
                </div>

                <div class="col-md-2" style="float: left;">
                  <label>Numero Client :</label>
                  <input type="text" name="client_num" class="form-control" id="client_num">
                </div>

                <div class="col-md-2" style="float: left;">
                  <label>Type De Paiement :</label>
                  <select name="type" id="type" class="form-control" required="required">
                    <option value="1">Ecpese</option>
                    <option value="2">Check</option>
                  </select>
                </div>

                <div class="col-md-3" style="float: left;">
                  <label>Date De Vent :</label>
                  <input type="date" class="form-control" name="date" id="date" required="required">
                </div>

                <div style="clear: both;"></div>

              </div> 
              <hr>
              <div id="result">
                <?php $products = $prod->getAllProduct(); ?>
                <div class="form2" style="padding-top: -5px;">
                  <div class="col-md-3" style="float: left;">
                    <label>Model :</label>
                    <select name="model" class="form-control model" required="required">
                          <option>Choisie un Model</option>
                      <?php foreach($products as $product){ ?>
                              <option value="<?php echo $product['product_id']; ?>"><?php echo $product['product_name']; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="col-md-3" style="float: left;">
                    <label>Quantitie :</label>
                    <input type="text" name="quant" class="form-control quant">
                  </div>
                  <div class="col-md-3" style="float: left;">
                    <label>Prix Unitaire :</label>
                    <input type="text" name="unitie" class="form-control unitie" id='unitie'>
                  </div>
                  <div class="col-md-3" style="float: left;">
                    <label>Prix :</label>
                    <input type="text" name="prix" class="form-control prix">
                  </div>
                    
                  <div style="clear: both;"></div>
                </div>
              </div>
              <hr>
              <div class="total" style="margin-top: 15px">
                <div class="col-md-3 offset-md-3" style="float: left;">
                  <label>Total Des Pieces :</label>
                  <input type="text" class="form-control " name="tot-pic" id="tot-pic">
                </div>
                <div class="col-md-3 offset-md-3" style="float: left;">
                  <label>Prix Total :</label>
                  <input type="text" class="form-control" name="tot-prx" id="tot-prx">
                </div>
                <div style="clear: both;"></div>
              </div>
              <div class="paid" style="margin-top: 15px">
                <div class="col-md-3" style="float: left;">
                  <label>Montant Payé :</label>
                  <input type="text" class="form-control " name="paide" id="paide">
                </div>
                <div class="col-md-3 offset-md-3" style="float: left;">
                  <label>Montant à Payer :</label>
                  <input type="text" class="form-control" name="rest" id="rest">
                </div>
                <div style="clear: both;"></div>
                <hr>
              </div>
              
              <div class="sub">
                <div class="col-md-3 offset-md-6 printer" style="float: left;">
                  <input type="submit" name="print" value="Imprimer" class="btn btn-warning btn-block" style="margin-top: 40px">                  
                </div>
                <div class="col-md-3 submit" style="float: left;">
                  <input type="submit" name="order" value="Valider" class="btn btn-success btn-block" style="margin-top: 40px">
                </div>
                <div style="clear: both;"></div>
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