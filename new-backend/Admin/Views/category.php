<?php 
/* get pagination info */
$limit = PERPAGE;
$all_of_ele = $category->selectCategorys();
$pages = ceil(sizeof($all_of_ele) / $limit);
/* get cats */
$filter = 'cat_name';
$order = 'ASC';
$condition = ' ORDER BY '.$filter.' '.$order.' LIMIT '.$limit;
$AllCats = $category->selectCategorys($condition);
$i = 1;
/* statique panel info */
$statique = $category->getStatistique();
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
    <div class="stq-panel first-stq dark-shad">
        <p>Tout Les Categorie<i class="fa fa-sitemap fa-2x"></i></p>
        <span><?php echo $statique['all']; ?> Categorie</span>
    </div>
    <div class="stq-panel second-stq dark-shad">
        <p>Categorie Pére<i class="fa fa-cube fa-2x"></i></p>
        <span><?php echo $statique['fathers']; ?> Categorie</span>
    </div>
    <div class="stq-panel therd-stq dark-shad">
        <p>Categorie Fis<i class="fa fa-cubes fa-2x"></i></p>
        <span><?php echo $statique['child']; ?> Categorie</span>
    </div>
</div>

<!-- client table holder -->
<div class="tabel-holder darker-shad">
<!-- Add New Client Link -->
    <div class="add-member">
        <!-- Add New product Link -->
        <span id="add" data-add="add" class="add-new-ele"><i class="fa fa-fw fa-plus"></i>Ajouter Nouveau Categories</span>
        <!-- search product link -->
        <form id="search-in" data-dest="category">
            <input type="text" name="target" class="target" placeholder="Cherche une categorie" required="required">
            <select class="column" name="column" required>
                <option value="">Chercher par</option>
                <option value="0">Nom</option>
                <option value="1">Description</option>
                <option value="2">Pére</option>
            </select>
            <input type="submit" name="submit" value="Trouver" class="btn btn--blue search-btn">
        </form>
    </div>
    <!-- add new category form -->
    <div class="add-form" id="add-form">
        <?php include_once 'inc/forms/new-category.php'; ?>        
    </div>
    <!-- search category result table -->
    <div id="search-result">
    </div>
    <!-- category result table -->
    <div class="table-responsive pag-tab">
        <?php include 'inc/tabels/category-table.php' ?>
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
        <input type="hidden" id="hidden-query" value="<?php echo $filter;?>" data-order="<?php echo $order;?>" data-table="category">
    </div>
</div>