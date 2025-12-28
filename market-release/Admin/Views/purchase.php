<?php /* count table pages */
$limit = PERPAGE;
$all_of_ele = $purchase->selectPurchases();
$pages = ceil(sizeof($all_of_ele) / $limit);
/* get purchases */
$filter = 'purchase_date';
$order = 'ASC';
$condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$limit;
$Allpurchase = $purchase->selectPurchases($condition);
$i = 1;
/* statique panel info */
$date = '01-01-2020';
$statique = $purchase->getStatistique($date);
?>
<!-- Interactive POP-UP show user info -->
<div class="pop-up">
    <div class="in-pop">
        <span class="close"> <i class="fa fa-close fa-lg colored"></i></span>
        <div id="resault"></div>
    </div>
</div>

<!-- statistique section -->
<div class="statique-section">
	<div class="filter-panel dark-shad">
        <div class="sorting">
            <label>Afficher Les Statistiques De : </label>
            <select name="sort" class="inpt-sort ord-sort" id="sort-date">
                  <option value="0">Tout le temp</option>
                  <option value="1">Aujourd'hui</option>
                  <option value="7">Cette semaine</option>
                  <option value="30">Ce mois-ci</option>
                  <option value="90">Les 3 derniers mois</option>
                  <option value="180">Les 6 derniers mois</option>
                  <option value="365">La dernier anné</option>
            </select>
        </div>
    </div>
    <div class="stq-panels"> 
        <div class="stq-panel first-stq dark-shad">
            <p>Valeur Des Achats<i class="fa fa-shopping-cart fa-2x"></i></p>
            <span><?php echo $statique['all']; ?>.00DA</span>
        </div>
        <div class="stq-panel second-stq dark-shad">
            <p>Montant Payé<i class="fa fa-money fa-2x"></i></p>
            <span><?php echo $statique['payed']; ?>.00DA</span>
        </div>
        <div class="stq-panel therd-stq dark-shad">
            <p>Montant Des Dettes<i class="fa fa-credit-card-alt fa-2x"></i></p>
            <span><?php echo $statique['debts']; ?>.00DA</span>
        </div>
        <div class="stq-panel forth-stq dark-shad">
            <p>Produit Achte<i class="fa fa-tags fa-2x"></i></p>
            <span><?php echo $statique['prods']; ?> Produit</span>
        </div>
    </div>
</div>

<!-- table holder -->
<div class="tabel-holder darker-shad">
    <div class="add-member">
        <!-- Add New purchase Link -->
        <span id="add" data-add="add" class="add-new-ele"><i class="fa fa-fw fa-plus"></i>Nouvel Achat</span>
        <!-- search purechase link -->
        <form id="search-in" data-dest="purchase">
            <input type="text" name="target" class="target" placeholder="Cherche un Bon d'achat" required>
            <select class="column" name="column" required>
                <option>Chercher par</option>
                <option value="0">numero</option>
                <option value="1">Admin</option>
                <option value="2">fourniseur</option>
            </select>
            <input type="submit" name="submit" value="Trouver" class="btn btn--blue search-btn">
        </form>
    </div>
    <!-- Add New product form -->
    <div class="add-form" id="add-form">
        <?php include_once 'inc/forms/new-purchase.php'; ?>
    </div>
    <!-- search product result table -->
    <div id="search-result">
    </div>
    <div class="table-responsive pag-tab">
        <?php include 'inc/tabels/purchase-table.php'; ?>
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
        <input type="hidden" id="hidden-query" value="<?php echo $filter;?>" data-order="<?php echo $order;?>" data-table="purchase">
    </div>
</div>