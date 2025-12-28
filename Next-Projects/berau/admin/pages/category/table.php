<div class="container-fluid">

	<h2 class="page-header text-center"><i class="fa fa-fw fa-users fa-lg" style="margin-right: 10px"></i>Tableau des Categories</h2>

    <!-- New Add Link -->
    <div class="col-md-12 text-right" style="padding-bottom: 15px;">
        <a href="index.php?action=category&section=new-add"><i class="fa fa-fw fa-plus"></i>Ajouter Nouveau Categories</a>
    </div>

    <!-- Start Table -->
    <div class="table-responsive col-md-12" style="background: #f8f8f8;padding: 20px;border: 1px solid #e8e8e8">
        <table class="table table-hover text-left">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom </th>
                    <th>Role</th>
                    <th>Parent</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
        <?php

            /* Select All Categorys */
            $Allcate = $cate->selectAllCategory();

            /* Sample Counter */
            $i = 1;

            /* Show Categorys With A Loop */
            foreach ($Allcate as $cat):

            /* Set The Role */
            $role = $cat['role'] == 0 ? 'Parent' : 'Enfant';

            /* Set The Prent Name */
            $id = $cat['parent_id'];
            $Parent = $cate->getFatherCategory($id)
        ?>
                <tr class="text-left">
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $cat['cat_name'];?></td>
                    <td><?php echo $role;?></td>
                    <td><?php echo $Parent['cat_name'];?></td>
                    <td>
                        <a href="controller/delte.c.php?source=category&id=<?php echo $cat['cat_id']; ?>" class="confirm btn btn-sm btn-danger">Suprime</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div style="clear: both;"></div>
    </div>    
</div>