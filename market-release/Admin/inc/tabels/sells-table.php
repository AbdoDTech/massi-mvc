<table class="table table-hover" id="client-table">
    <thead class="table table-hover">
        <tr>
            <th>#</th>
            <th>Numero</th>
            <th class="filter" data-filter="admin" data-order="<?php echo $order; ?>">Vendu par <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="price" data-order="<?php echo $order; ?>">Prix <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="sell_date" data-order="<?php echo $order; ?>">Date<i class="fa fa-caret-down fa-lg"></i></th>
            <th colspan="2">Option</th>
            <input type="hidden" data-name="sells">
        </tr>
    </thead>

    <tbody>
        <?php
        foreach ($AllSells as $sell):
        ?>
        <tr class="slided-col">
            <td><?php echo $i++; ?></td>
            <td><?php echo $sell['number'];?></td>
            <td><?php echo $sell['admin'];?></td>
            <td><?php echo $sell['price'];?>.00 DA</td>
            <td><?php echo $sell['sell_date'];?></td>
            <td><span class="fa fa-eye fa-lg colored see-info" data-id="<?php echo $sell['sell_id'];?>" data-name="sells"></span></td>
            <td>
                <?php if($_SESSION['admin']['position'] === 'boss'){ ?>
                <span class="fa fa-trash fa-lg colored deleteme" data-id="<?php echo $sell['sell_id'];?>" data-name="sells"></span>
                <input type="hidden" class="myimg" value="none">
                <?php } ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>