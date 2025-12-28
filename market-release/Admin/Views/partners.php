<?php /* count table pages */
if($_SESSION['admin']['position'] === 'boss'){
$limit = PERPAGE;
$all_of_ele = $partners->selectPartners();
$pages = ceil(sizeof($all_of_ele) / $limit);
/* get products */
$filter = 'duration';
$order = 'ASC';
$condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$limit;
$AllPartners = $partners->selectPartners($condition);
$i = 1;
/* officiel partner */
$condition = " WHERE duration > now() LIMIT 12";
$officiels = $partners->selectPartners($condition);
?>
<!-- Interactive POP-UP shows product info -->
<div class="pop-up">
    <div class="in-pop">
        <span class="close"> <i class="fa fa-close fa-lg colored"></i></span>
        <div id="resault"></div>
    </div>
</div>

<!-- statistique section -->
<div class="partners-section">
    <h3 class="dark-shad p-header">Les Sponsor Actif</h3>
    <div class="p-body">
        <?php foreach($officiels as $officiel){ ?>
        <div class="partner dark-shad" id="ptnr-<?php echo $officiel['partner_id'];?>">
            <i class="fa fa-close fa-md deshow" data-id="<?php echo $officiel['partner_id'];?>"></i>
            <img src="uplaod/partners/<?php echo $officiel['partner_logo'];?>">
            <h4><?php echo $officiel['partner_name'];?></h4>
            <p><?php echo $officiel['duration'];?></p>
        </div>
        <?php } ?>
    </div>
</div>

<!-- client table holder -->
<div class="tabel-holder dark-shad"> 
    <div class="add-member">
        <!-- Add New product Link -->
        <span id="add" data-add="add" class="add-new-ele"><i class="fa fa-fw fa-plus"></i>Ajouter Nouveau Partenair</span>
        <!-- search product link -->
        <form id="search-in" data-dest="partners">
            <input type="text" name="target" class="target" placeholder="Cherche un partenair">
            <select class="column" name="column">
                <option>Chercher par</option>
                <option value="0">Nom</option>
                <option value="1">Description</option>
                <option value="2">Marque</option>
            </select>
            <input type="submit" name="submit" value="Trouver" class="btn btn--blue search-btn">
        </form>
    </div>
    <!-- Add New product form -->
    <div class="add-form" id="add-form">
        <?php include_once 'inc/forms/new-partner.php'; ?>        
    </div>
    <!-- search product result table -->
    <div id="search-result"></div>
    <!-- product table -->
    <div class="table-responsive pag-tab">
        <?php include 'inc/tabels/partners-table.php' ?>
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
        <input type="hidden" id="hidden-query" value="<?php echo $filter;?>" data-order="<?php echo $order;?>" data-table="partners">
    </div>
</div>
<?php }else{
    header('location: index.php');
} ?>