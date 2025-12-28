<div class="container-fluid">

<?php

    if(isset($_GET['condition'])){
        if($_GET['condition'] == 1){
            $others = 'WHERE cat = 1';
        }elseif($_GET['condition'] == 2){
            $others = 'WHERE cat = 2';
        }elseif($_GET['condition'] == 3){
            $others = 'WHERE action = 1';
        }elseif($_GET['condition'] == 4){
            $others = 'WHERE action = 2';
        }else{
            $others = '';
        }
    }else{
        $others = '';
    }
    $others .= ' ORDER BY insc_date ASC';
    $Allresources = $resources->selectResources($others);
    $i = 1;

?>

<?php if(isset($_GET['result'])){ 
    $result = $_GET['result'] == 'succ' ? 'success' : 'danger';
    $result1 = $_GET['result'] == 'succ' ? 'Modification Enregistre' : 'Votre Modification sont pas Enregistre';
?>
    <div class="col-sm-12 main" style="padding: 0">
        <div class="alert alert-<?php echo $result; ?> alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span></button>
            <strong><?php echo $result1; ?> </strong>
        </div>
    </div>    
<?php }?>
    <!-- Page Header -->
	<h2 class="page-header text-center"><i class="fa fa-fw fa-users fa-lg" style="margin-right: 10px"></i>Tableau des Resource</h2>

    <!-- Filtring Buttons -->
    <div class="col-md-8 text-left" style="padding-bottom: 15px;">
        <a href="index.php?action=resource" style="margin: 10px 3% 10px 0;"><i class="fa fa-fw fa-th"></i>Tout</a>
        <a href="index.php?action=resource&condition=1" style="margin: 10px 3% 10px 0"><i class="fa fa-fw fa-car"></i>Mobilier</a>
        <a href="index.php?action=resource&condition=2" style="margin: 10px 3% 10px 0"><i class="fa fa-fw fa-building-o"></i>Imobilier</a>
        <a href="index.php?action=resource&condition=3" style="margin: 10px 3% 10px 0"><i class="fa fa-fw fa-tag"></i>Avendre</a>
        <a href="index.php?action=resource&condition=4" style="margin: 10px 3% 10px 0"><i class="fa fa-fw fa-bookmark"></i>Location</a>
    </div>

    <!-- New-add Link -->
    <div class="col-md-4 text-right" style="padding-bottom: 15px;">
        <a href="index.php?action=resource&section=new-add"><i class="fa fa-fw fa-plus"></i>Ajouter Nouveau Resource</a>
    </div>

    <!-- Result Table -->
    <div class="table-responsive" style="background: #f8f8f8;padding: 20px;border: 1px solid #e8e8e8">
        <table class="table table-hover text-left">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom </th>
                    <th>Adresse</th>
                    <th>Numero</th>
                    <th>Date</th>
                    <th>Action</th>
                    <th>Category</th>
                    <th>Voir</th>
                    <th>Supreme</th>
                </tr>
            </thead>
            <tbody>
                <?php

                    foreach ($Allresources as $resource):
                    $action = $resource['action'] == 1 ? 'Avendre' : 'Location';
                    $category = $cate->getCategoryNameById($resource['cat']);

                ?>
                <tr class="text-left">
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $resource['full_name'];?></td>
                    <td><?php echo $resource['adresse'];?></td>
                    <td>0 <?php echo $resource['number'];?></td>
                    <td><?php echo $resource['insc_date'];?></td>
                    <td><?php echo $action;?></td>
                    <td><?php echo $category['cat_name'];?></td>
                    <td><a href="index.php?action=resource&section=one&id=<?php echo $resource['resource_id']; ?>" class="btn btn-sm btn-info"> voir</a></td>
                    <td><a href="controller/delte.c.php?source=cliente&id=<?php echo $resource['res_id']; ?>" class="confirm btn btn-sm btn-danger">Suprime </a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div style="clear: both;"></div>
    </div>    
</div>