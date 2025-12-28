<table class="table table-hover" id="client-table">
    <thead>
        <tr>
            <th>#</th>
            <th class="filter" data-filter="fname" data-order="<?php echo $order; ?>">Nom & Prenom <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="email" data-order="<?php echo $order; ?>">Email <i class="fa fa-caret-down fa-lg"></i></th>
            <th>Numero Tel</th>
            <th class="filter" data-filter="date_of_join" data-order="<?php echo $order; ?>">Rejoinder <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="num_orders" data-order="<?php echo $order; ?>">Num Cmd <i class="fa fa-caret-down fa-lg"></i></th>
            <th colspan="2">Option</th>
            <input type="hidden" data-name="clients">
        </tr>
    </thead>

    <tbody>
        <?php
        foreach ($AllClients as $client):
        ?>
        <tr class="slided-col">
            <td><?php echo $i++; ?></td>
            <td><?php echo $client['fname'] . ' ' . $client['lname'];?></td>
            <td><?php echo $client['email'];?></td>
            <td>0 <?php echo $client['phone_num'];?></td>
            <td><?php echo $client['date_of_join'];?></td>
            <td><a href=""><?php echo $client['num_orders'];?> </a></td>
            <td><span class="fa fa-eye fa-lg colored see-info" data-id="<?php echo $client['user_id'];?>" data-name="clients"></span></td>
            <td>
                <?php if($_SESSION['admin']['position'] === 'boss'){ ?>
                <span class="fa fa-trash fa-lg colored deleteme" data-id="<?php echo $client['user_id'];?>" data-name="clients"></span>
                <input type="hidden" class="myimg" value="none">
                <?php } ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>