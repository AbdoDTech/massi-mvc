<?php /* count table pages */
$limit = PERPAGE;
$all_of_ele = $product->selectProducts();
$pages = ceil(sizeof($all_of_ele) / $limit);
/* get products */
$filter = 'prod_quanti';
$order = 'ASC';
$condition = " ORDER BY $filter $order LIMIT $limit";
$AllProduct = $product->selectProducts($condition);
$others = ' WHERE cat_level = 1';
$fathers = $category->selectCategorys($others);
$i = 1;
/*new products*/
$newProduct = $product->selectNewProducts();
/* statique panel info */
$statique = $product->getStatistique();
?>
<!-- Interactive POP-UP shows product info -->
<div class="pop-up">
    <div class="in-pop">
        <span class="close"> <i class="fa fa-close fa-lg colored"></i></span>
        <div id="resault"></div>
    </div>
</div>

<!-- statistique section -->
<div class="statique-section">
    <div class="stq-panel first-stq dark-shad">
        <p>Tout Les Produit<i class="fa fa-tags fa-2x"></i></p>
        <span><?php echo $statique['all']; ?> Produit</span>
    </div>
    <div class="stq-panel second-stq dark-shad">
        <p>Produit Disponible<i class="fa fa-tag fa-2x"></i></p>
        <span><?php echo $statique['fully']; ?> Produit</span>
    </div>
    <div class="stq-panel therd-stq dark-shad">
        <p>Produit pas disponible<i class="fa fa-exclamation-triangle fa-2x"></i></p>
        <span><?php echo $statique['empty']; ?> Produit</span>
    </div>
    <div class="stq-panel forth-stq dark-shad">
        <p>valeur des produits<i class="fa fa-money fa-2x"></i></p>
        <span><?php echo $statique['value']; ?>.00DA</span>
    </div>
</div>

<!-- client table holder -->
<div class="tabel-holder dark-shad"> 
    <div class="add-member">
        <!-- Add New product Link -->
        <span id="add" data-add="add" class="add-new-ele"><i class="fa fa-fw fa-plus"></i>Ajouter Un Nouveau Produit</span>
        <!-- search product link -->
        <form id="search-in" data-dest="product">
            <input type="text" name="target" class="target" placeholder="Cherche un produit">
            <select class="column" name="column">
                <option>Chercher par</option>
                <option value="0">Nom</option>
                <option value="1">Description</option>
                <option value="2">Code Bar</option>
            </select>
            <input type="submit" name="submit" value="Trouver" class="btn btn--blue search-btn">
        </form>
    </div>
    <!-- Add New product form -->
    <div class="add-form" id="add-form">
        <?php include_once 'inc/forms/new-product.php'; ?>        
    </div>
    <!-- search product result table -->
    <div id="search-result"></div>
    <!-- new product table -->
    <div class="table-responsive new-pro-table">
        <?php include 'inc/tabels/new-product-table.php' ?>
    </div>
    <!-- product table -->
    <div class="table-responsive pag-tab">
        <?php include 'inc/tabels/product-table.php' ?>
    </div>
    <div class="paggination">
        <span class="dst-page dst-prev"><i class="fa fa-arrow-left"></i></span>
        <p>
            <span class="dst-page current" data-page="1">1</span>
        <?php for ($i=2; $i <= $pages; $i++) {
           echo '<span class="dst-page" data-page="'.$i.'">'.$i.'</span>';
        } ?>
        </p>
        <span class="dst-page dst-next" data-max="<?php echo $pages;?>"><i class="fa fa-arrow-right"></i></span>
        <input type="hidden" id="hidden-query" value="<?php echo $filter;?>" data-order="<?php echo $order;?>" data-table="product">
    </div>
</div>