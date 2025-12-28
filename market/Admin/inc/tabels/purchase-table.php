<table class="table table-hover" id="client-table">
    <thead class="table table-hover">
        <tr>
            <th>#</th>
            <th class="filter" data-filter="admin" data-order="<?php echo $order; ?>">Ajouter Par <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="resource" data-order="<?php echo $order; ?>">Fourniseur <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="remaining_amount" data-order="<?php echo $order; ?>">Etat <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="total_amount" data-order="<?php echo $order; ?>">Montant total <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="paid_amount" data-order="<?php echo $order; ?>">Payé <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="remaining_amount" data-order="<?php echo $order; ?>">Le reste <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="purchase_date" data-order="<?php echo $order; ?>">Date D'achat <i class="fa fa-caret-down fa-lg"></i></th>
            <th colspan="2">Option</th>
            <input type="hidden" data-name="purchase">
        </tr>
    </thead>

    <tbody>
        <?php
        if($Allpurchase['status'] == 1){
            foreach ($Allpurchase['content'] as $purchase):
                $stat = $purchase['remaining_amount'] == 0 ? 'Payé' : 'Dettes';
            ?>
            <tr class="slided-col">
                <td><?php echo $i++; ?></td>
                <td><?php echo $purchase['admin'];?></td>
                <td><?php echo $purchase['resource'];?></td>
                <td><?php echo $stat;?></td>
                <td><?php echo $purchase['total_amount'];?>.00 DA</td>
                <td><?php echo $purchase['paid_amount'];?>.00 DA</td>
                <td><?php echo $purchase['remaining_amount'];?>.00 DA </td>
                <td><?php echo $purchase['purchase_date'];?></td>
                <td><span class="fa fa-eye fa-lg colored see-info" data-id="<?php echo $purchase['purchase_id'];?>" data-name="purchase"></span></td>
                <?php if($_SESSION['admin']['position'] === 'boss'){ ?>
                <td>
                    <span class="fa fa-trash fa-lg colored deleteme" data-id="<?php echo $purchase['purchase_id'];?>" data-name="purchase"></span>
                    <input type="hidden" class="myimg" value="none">
                </td>
                <?php } ?>
            </tr>
        <?php endforeach; 
        }else{
            echo 'il n\'y a pas un bon d\'achat pour montrer';
        } ?>
    </tbody>
</table>