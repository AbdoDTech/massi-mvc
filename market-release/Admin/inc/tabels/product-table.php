<table class="table table-hover" id="client-table">
    <thead>
        <tr>
            <th>#</th>
            <th class="filter" data-filter="prod_name" data-order="<?php echo $order;?>">Nom<i class="fa fa-caret-down fa-lg"></i></th>
            <th>Description</th>
            <th class="filter" data-filter="prod_quanti" data-order="<?php echo $order;?>">Quantitie<i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="prod_sell" data-order="<?php echo $order;?>">Prix Vent <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="prod_buy" data-order="<?php echo $order;?>">Prix Achat<i class="fa fa-caret-down fa-lg"></i></th>
            <th colspan="3">Option</th>
            <input type="hidden" data-name="product">
        </tr>
    </thead>

    <tbody>
        <?php
        foreach ($AllProduct as $prod):
        ?>
            <tr class="slided-col">
                <td><?php echo $i++; ?></td>
                <td><?php echo $prod['prod_name'];?></td>
                <td><?php echo $prod['prod_desc'];?></td>
                <td><?php echo $prod['prod_quanti']?> Piece</td>
                <td><?php echo $prod['prod_sell'];?>.00 DA</td>
                <td><?php echo $prod['prod_buy'];?>.00 DA</td>
                <td><span class="fa fa-eye fa-lg colored see-info" data-id="<?php echo $prod['prod_id'];?>" data-name="product"></span></td>
                <?php if($_SESSION['admin']['position'] === 'boss'){ ?>
                <td><span class="fa fa-edit fa-lg colored editme" data-id="<?php echo $prod['prod_id'];?>" data-name="product"></span></td>
                <td>
                    <span class="fa fa-trash fa-lg colored deleteme" data-id="<?php echo $prod['prod_id'];?>" data-name="product"></span>
                    <input type="hidden" class="myimg" value="<?php echo $prod['prod_img'];?>">
                </td>
                <?php } ?>
            </tr>
        <?php 
        endforeach; ?>
    </tbody>
</table>