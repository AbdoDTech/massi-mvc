<?php /* count table pages */
if($_SESSION['admin']['position'] === 'boss'){
$limit = PERPAGE;
$all_of_ele = $admins->selectAdmins();
$pages = ceil(sizeof($all_of_ele) / $limit);
/* admins table info */
$filter = 'admin_id';
$order = 'ASC';
$condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$limit;
$Alladmins = $admins->selectAdmins($condition);
$i = 1;

/* statique panel info */
$statique = $admins->getStatistique();
?>
<!-- Interactive POP-UP show admin info -->
<div class="pop-up">
    <div class="in-pop">
       <span class="close"> <i class="fa fa-close fa-lg colored"></i></span>
        <div id="resault"></div>
    </div>
</div>

<!-- statistique section -->
<div class="statique-section">
    <div class="stq-panel first-stq dark-shad">
        <p>Tout<i class="fa fa-user fa-2x"></i></p>
        <span><?php echo $statique['all']; ?> Admin</span>
    </div>
    <div class="stq-panel second-stq dark-shad">
        <p>Caissie<i class="fa fa-credit-card fa-2x"></i></p>
        <span><?php echo $statique['caisse']; ?> Caissier</span>
    </div>
    <div class="stq-panel therd-stq dark-shad">
        <p>Modérateur<i class="fa fa-desktop fa-2x"></i></p>
        <span><?php echo $statique['moderateur']; ?> Modérateur</span>
    </div>
    <div class="stq-panel forth-stq dark-shad">
        <p>Livreur<i class="fa fa-truck fa-2x"></i></p>
        <span><?php echo $statique['delivry']; ?> Livreur</span>
    </div>
</div>

<!-- admin table holder -->
<div class="tabel-holder darker-shad">
    <div class="add-member">
        <!-- Add New admin Link -->
        <span id="add" data-add="add" class="add-new-ele"><i class="fa fa-fw fa-plus"></i>Ajouter Nouveau Admin</span>
        <!-- search admin form -->
        <form id="search-in" data-dest="admins">
            <input type="text" name="target" class="target" placeholder="Cherche un Admin" required>
            <select class="column" name="column" required>
                <option>Chercher par</option>
                <option value="0">Nom</option>
                <option value="1">Vrai Nom</option>
                <option value="2">Email</option>
                <option value="3">Role</option>
            </select>
            <input type="submit" name="submit" value="Trouver" class="btn btn--blue search-btn">
        </form>
    </div>
    <!-- Add New admin form -->
    <div class="add-form" id="add-form">
        <?php include_once 'inc/forms/new-admin.php'; ?>        
    </div>
    <!-- search admin result table -->
    <div id="search-result"></div>
    <!-- admins tabel -->
    <div class="table-responsive pag-tab">
        <?php include 'inc/tabels/admin-table.php' ?>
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
        <input type="hidden" id="hidden-query" value="<?php echo $filter;?>" data-order="<?php echo $order;?>" data-table="admins">
    </div>
</div>
<?php }else{
    header('location: index.php');
} ?>