<table class="table table-hover" id="client-table">
    <thead class="table table-hover">
        <tr>
            <th>#</th>
            <th>Nom </th>
            <th class="filter" data-filter="status" data-order="<?php echo $order; ?>">Statut <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="order_type" data-order="<?php echo $order; ?>">livraison <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="order_date" data-order="<?php echo $order; ?>">Date de Command <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="delivred_date" data-order="<?php echo $order; ?>">Date De Livraison <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="total_price" data-order="<?php echo $order; ?>">Prix Total <i class="fa fa-caret-down fa-lg"></i></th>
            <th colspan="2">Option</th>
            <input type="hidden" data-name="orders">
        </tr>
    </thead>

    <tbody>
        <?php
        foreach ($AllOrders as $orders):
        	$cliente = $client->selectClient($orders['client_id']);
        	$d_date = $orders['delivred_date'] === '0000-00-00 00:00:00' ? 'Pas Livré' : $orders['delivred_date'];
        ?>
        <tr class="slided-col">
            <td><?php echo $i++; ?></td>
            <td><?php echo $cliente['fname'].' '.$cliente['lname'];?></td>
            <td><?php echo $orders['status'];?></td>
            <td><?php echo $orders['order_type'];?></td>
            <td><?php echo $orders['order_date'];?></td>
            <td><?php echo $d_date;?> </td>
            <td><?php echo $orders['total_price'];?>.00 DA</td>
            <td><span class="fa fa-eye fa-lg colored see-info" data-id="<?php echo $orders['order_id'];?>" data-name="orders"></span></td>
            <td>
                <?php if($_SESSION['admin']['position'] === 'boss'){ ?>
                <span class="fa fa-trash fa-lg colored deleteme" data-id="<?php echo $orders['order_id'];?>" data-name="orders"></span>
                <input type="hidden" class="myimg" value="none">
                <?php } ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>