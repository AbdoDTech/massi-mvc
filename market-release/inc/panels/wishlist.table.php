<table class="prod-table br br-rd">
    <thead>
        <tr>
            <th>#</th>
            <th class="filter" data-filter="prod_desc">Description</th>
            <th class="filter" data-filter="prod_sell">Voir</th>
            <th class="filter" data-filter="prod_sell">Au Panie</th>
            <th class="filter" data-filter="prod_sell">Suprimer</th>
            <input type="hidden" data-name="product">
        </tr>
    </thead>
    <tbody>
        <?php
        for($x = 4; $x < $volume; $x++){
            $prod = $wish_list['content'][$x];
        ?>
            <tr class="table-prodect">
                <input type="hidden" name="prod-id" class="his-id" data-id="<?php echo $prod['prod_id'];?>">
                <td><?php echo $x+1; ?></td>
                <td><?php echo $prod['prod_desc'];?></td>
                <td class="see-product"><span class="fa fa-eye fa-lg colored"> </span></td>
                <td class="buy-product p-tbl"><span class="fa fa-cart-plus fa-lg colored"> </span></td>
                <td class="love-product active p-tbl"><span class="fa fa-trash fa-lg colored"> </span></td>
            </tr>
        <?php 
        } ?>
    </tbody>
</table>