<table class="table table-hover" id="client-table">
    <thead>
        <tr>
            <th>#</th>
            <th class="filter" data-filter="source_name" data-order="<?php echo $order?>">Nom<i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="phone" data-order="<?php echo $order?>">Numero</th>
            <th class="filter" data-filter="category" data-order="<?php echo $order?>">categorie<i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="brand" data-order="<?php echo $order?>">La Marque <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="operations" data-order="<?php echo $order?>">Opérations<i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="depts" data-order="<?php echo $order?>">Dettes<i class="fa fa-caret-down fa-lg"></i></th>
            <th colspan="2">Option</th>
            <input type="hidden" data-name="sources">
        </tr>
    </thead>

    <tbody>
        <?php
        foreach ($AllSources as $source):
        ?>
            <tr class="slided-col">
                <td><?php echo $i++; ?></td>
                <td><?php echo $source['source_name'];?></td>
                <td>0<?php echo $source['phone'];?></td>
                <td><?php echo $source['category']?></td>
                <td><?php echo $source['brand'];?></td>
                <td><?php echo $source['operations'];?> Achat</td>
                <td><?php echo $source['depts'];?>.00 DA</td>
                <td><span class="fa fa-edit fa-lg colored editme" data-id="<?php echo $source['source_id'];?>" data-name="sources"></span></td>
                <td>
                    <span class="fa fa-trash fa-lg colored deleteme" data-id="<?php echo $source['source_id'];?>" data-name="sources"></span>
                    <input type="hidden" class="myimg" value="none">
                </td>
            </tr>
        <?php 
        endforeach; ?>
    </tbody>
</table>