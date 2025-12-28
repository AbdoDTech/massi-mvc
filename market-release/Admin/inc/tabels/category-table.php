<table class="table table-hover" id="client-table">
    <thead>
        <tr>
            <th>#</th>
            <th class="filter" data-filter="cat_name" data-order="<?php echo $order?>">Nom <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="cat_description" data-order="<?php echo $order?>">Description</i></th>
            <th class="filter" data-filter="cat_level" data-order="<?php echo $order?>">Niveau de Catégorie<i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="cat_father" data-order="<?php echo $order?>">Pere Catégorie <i class="fa fa-caret-down fa-lg"></i></th>
            <th colspan="3">Option</th>
            <input type="hidden" data-name="category">
        </tr>
    </thead>

    <tbody>
        <?php
        foreach ($AllCats as $cat):
            $level = $cat['cat_level'] == 0 ? 'Catégorie' : 'Sous Catégorie';
            $father_name = $category->selectCategory($cat['cat_father']);
            $father = $cat['cat_father'] == 0 ? 'Pas de Parent' : $father_name['cat_name'];
        ?>
            <tr class="slided-col">
                <td><?php echo $i++; ?></td>
                <td><?php echo $cat['cat_name'];?></td>
                <td><?php echo $cat['cat_description'];?></td>
                <td><?php echo $level;?></td>
                <td><?php echo $father;?></td>
                <td><span class="fa fa-eye fa-lg colored see-info" data-id="<?php echo $cat['cat_id'];?>" data-name="category"></span></td>
                <?php if($_SESSION['admin']['position'] === 'boss'){ ?>
                <td><span class="fa fa-edit fa-lg colored editme" data-id="<?php echo $cat['cat_id'];?>" data-name="category"></span></td>
                <td>
                    <span class="fa fa-trash fa-lg colored deleteme" data-id="<?php echo $cat['cat_id'];?>" data-name="category"></span>
                    <input type="hidden" class="myimg" value="<?php echo $cat['cat_picture'];?>">
                </td>
                <?php } ?>
            </tr>
        <?php 
        endforeach; ?>
    </tbody>
</table>