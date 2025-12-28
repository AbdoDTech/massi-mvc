<?php /* count table pages */
$limit = PERPAGE;
$all_of_ele = $resource->selectSources();
$pages = ceil(sizeof($all_of_ele) / $limit);
/* get products */
$filter = 'depts';
$order = 'DESC';
$condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$limit;
$AllSources = $resource->selectSources($condition);
$categorys = $category->selectCategorys();
$i = 1;
?>
<!-- Interactive POP-UP shows product info -->
<div class="pop-up">
    <div class="in-pop">
        <span class="close"> <i class="fa fa-close fa-lg colored"></i></span>
        <div id="resault"></div>
    </div>
</div>

<!-- client table holder -->
<div class="tabel-holder dark-shad"> 
    <div class="add-member">
        <!-- Add New product Link -->
        <span id="add" data-add="add" class="add-new-ele"><i class="fa fa-fw fa-plus"></i>Ajouter Un Nouveau Fournisseur</span>
        <!-- search product link -->
        <form id="search-in" data-dest="sources">
            <input type="text" name="target" class="target" placeholder="Cherche un Fournisseur">
            <select class="column" name="column">
                <option>Chercher par</option>
                <option value="0">Nom</option>
                <option value="1">Telephone</option>
                <option value="2">categorie</option>
                <option value="3">Marque</option>
            </select>
            <input type="submit" name="submit" value="Trouver" class="btn btn--blue search-btn">
        </form>
    </div>
    <!-- Add New product form -->
    <div class="add-form" id="add-form">
        <?php include_once 'inc/forms/new-source.php'; ?>        
    </div>
    <!-- search product result table -->
    <div id="search-result"></div>
    <!-- product table -->
    <div class="table-responsive pag-tab">
        <?php include 'inc/tabels/sources-table.php' ?>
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
        <input type="hidden" id="hidden-query" value="<?php echo $filter;?>" data-order="<?php echo $order;?>" data-table="sources">
    </div>
</div>