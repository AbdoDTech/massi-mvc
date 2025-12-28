<?php /* count table pages */
$limit = PERPAGE;
$all_of_ele = $client->selectClients();
$pages = ceil(sizeof($all_of_ele) / $limit);
/* clients table info */
$filter = 'date_of_join';
$order = 'ASC';
$condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$limit;
$AllClients = $client->selectClients($condition);
$i = 1;

/* statique panel info */
$date = '01-01-2020';
$statique = $client->getStatistique($date);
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
            <select name="sort" class="inpt-sort ord-sort" id="sort">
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
            <p>Total visiteurs<i class="fa fa-user fa-2x"></i></p>
            <span><?php echo $statique['visiturs']; ?> visiteur</span>
        </div>
        <div class="stq-panel second-stq dark-shad">
            <p>Tout Les Client<i class="fa fa-users fa-2x"></i></p>
            <span><?php echo $statique['all']; ?> Client</span>
        </div>
        <div class="stq-panel therd-stq dark-shad">
            <p>Client Active<i class="fa fa-smile-o fa-2x"></i></p>
            <span><?php echo $statique['active']; ?> Client</span>
        </div>
        <div class="stq-panel forth-stq dark-shad">
            <p>Non Active<i class="fa fa-meh-o fa-2x"></i></p>
            <span><?php echo $statique['sleep']; ?> Client</span>
        </div>
    </div>
</div>

<!-- client table holder -->
<div class="tabel-holder darker-shad">
    <div class="add-member">
        <!-- Add New client Link -->
        <span id="add" data-add="add" class="add-new-ele"><i class="fa fa-fw fa-plus"></i>Ajouter Nouveau client</span>
        <!-- search client link -->
        <form id="search-in" data-dest="clients">
            <input type="text" name="target" class="target" placeholder="Cherche un Client" required>
            <select class="column" name="column" required>
                <option>Chercher par</option>
                <option value="0">Email</option>
                <option value="1">Nom</option>
                <option value="2">Telephon</option>
                <option value="3">Adress</option>
            </select>
            <input type="submit" name="submit" value="Trouver" class="btn btn--blue search-btn">
        </form>
    </div>
    <div class="add-form" id="add-form">
        <?php include_once 'inc/forms/new-client.php'; ?>        
    </div>
    <!-- search client result table -->
    <div id="search-result"></div>
    <!-- clients tables -->
    <div class="table-responsive pag-tab">
        <?php include 'inc/tabels/client-table.php' ?>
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
        <input type="hidden" id="hidden-query" value="<?php echo $filter;?>" data-order="<?php echo $order;?>" data-table="clients">
    </div>
</div>