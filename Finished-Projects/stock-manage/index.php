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
          
          <div class="father-info" style="display: block;">
            <div class="col-md-3" style="float: left;">             
                <div class="stat st-memb">
                  <i class="fa fa-handshake fa-3X"></i>
                  <div class="inf">
                    <h4>Total Des Ventes</h4>
                    <div class="text-center">
                      <span style="font-size: 30px;font-weight: bold"><?php echo $order->countOrders(); ?></span>
                    </div>
                  </div>
                </div>
            </div>

            <div class="col-md-3" style="float: left;">
              
                <div class="stat st-pend">
                  <i class="fa fa-tags fa-3X"></i>
                  <div class="inf">
                    <h4>Total Des Marques</h4>
                    <div class="text-center">
                      <span style="font-size: 30px;font-weight: bold"><?php echo $brand->countBrands(); ?></span>
                    </div>
                  </div>  
                </div>
              
            </div>

            <div class="col-md-3" style="float: left;">
              
                <div class="stat st-item">
                  <i class="fa fa-boxes fa-3X"></i>
                  <div class="inf">
                    <h4>Total Des Modele</h4>
                    <div class="text-center">
                      <span style="font-size: 30px;font-weight: bold"><?php echo $prod->countProduct(); ?></span>
                    </div>
                  </div>  
                </div>
              
            </div>

            <div class="col-md-3" style="float: left;">
              
                <div class="stat st-items">
                  <i class="fa fa-boxes fa-3X"></i>
                  <div class="inf">
                    <h4>Total Des Produits</h4>
                    <div class="text-center">
                      <span style="font-size: 30px;font-weight: bold"><?php print_r($prod->CountPieces());?></span>
                    </div>
                  </div>  
                </div>
              
            </div>
            <div style="clear: both;"></div>
            <hr>
         
        </div>

        <div class="prod-table tab">
          
          <div class="table-responsive" style="padding: 1%">
            <table class="table table-hover table-bordered">
                <thead class="thead-darks">
                  <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Nome </th>
                    <th class="text-center">Marque</th>                      
                    <th class="text-center">prix</th>
                    <th class="text-center">Quantitie</th>
                    <th class="text-center">Modification</th>                       
                    <th class="text-center">Suprime</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                    $Allprod = $prod->getAllProduct("ORDER BY `product_id` DESC LIMIT 4");
                    $i = 1;
                    foreach ($Allprod as $product):
                        $bid = $product['brand_id'];
                        $brands = $brand->getBrandData("WHERE `brand_id` = '{$bid}'");
                ?>
                    <tr class="text-center">
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $product['product_name'];?></td>
                        <td><?php echo $brands['brand_name'];?></td>
                        <td><?php echo $product['price'];?>.00 DA</td>
                        <td><?php echo $product['quantity'];?> P</td>                            
                        <td><a href="product.php?action=edit&id=<?php echo $product['product_id']; ?>" class="btn btn-sm btn-warning btn-sm">Modifie</a></td>
                        <td><a href="controler/product.c.php?action=delete&id=<?php echo $product['product_id']; ?>" class="confirm btn btn-sm btn-danger btn-sm">Suprime</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div class="text-center"><a href="product.php">Voir Plus ....</a></div>
            
          </div>
          <hr>
        </div>

        <div class="brand-table tab">
          <div class="table-responsive" style="padding: 1%">
                <table class="table table-hover table-bordered">
                    <thead class="thead-darks">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Nom </th>
                            <th class="text-center">Number du Model</th>
                            <th class="text-center">Ajouter par</th>
                            <th class="text-center">La Date D'ajouter</th>
                            <th class="text-center">Modification</th>
                            <th class="text-center">Suprime</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $Allbrands = $brand->getAllBrands("ORDER BY `brand_id` DESC LIMIT 4");
                    $i = 1;
                    foreach ($Allbrands as $brand):
                    $user = $users->getUserById($brand['user_add']); 
                    ?>
                      <tr class="text-center">
                          <td><?php echo $i++; ?></td>
                          <td><?php echo $brand['brand_name'];?></td>
                          <td><?php echo $brand['brand_product'];?></td>
                          <td><?php echo $user['username'];?></td>
                          <td><?php echo $brand['add_date'];?></td>
                          <td><a href="brand.php?action=edit&id=<?php echo $brand['brand_id']; ?>" class="btn btn-sm btn-warning btn-sm">Modifie</a></td>
                          <td><a href="controler/brand.c.php?action=delete&id=<?php echo $brand['brand_id']; ?>" class="confirm btn btn-sm btn-danger btn-sm">Suprime</a></td>
                      </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="text-center"><a href="brand.php">Voir Plus ....</a></div>
            </div>
        </div>
        <!-- /.container-fluid -->

        <!-- Sticky Footer -->
<?php include_once 'inc/footer.php';
}
?>        
