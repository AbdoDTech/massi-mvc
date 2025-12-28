<table class="table table-hover" id="client-table"> 
    <thead>
        <tr>
            <th>#</th>
            <th class="filter" data-filter="admin_name" data-order="<?php echo $order?>">Nom <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="order_tr" data-order="<?php echo $order?>">Commande Servier<i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="comm_aprouve" data-order="<?php echo $order?>">Commentaire Aprouve<i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="prod_add" data-order="<?php echo $order?>">Produite Ajouter <i class="fa fa-caret-down fa-lg"></i></th>
            <th>Role</th>
            <th colspan="3">Option</th>
            <input type="hidden" data-name="admins">
        </tr>
    </thead>

    <tbody>
        <?php
        foreach ($Alladmins as $admin):
        ?>
        <tr class="slided-col">
            <td><?php echo $i++; ?></td>
            <td><?php echo $admin['full_name'];?></td>
            <td><?php echo $admin['order_tr'];?> Command</td>
            <td><?php echo $admin['comm_aprouve'];;?> Commentaire</td>
            <td><?php echo $admin['prod_add'];;?> Produite</td>
            <td class="role">
                <select class="admin-role" data-id="<?php echo $admin['admin_id'];?>">
                    <option class="real-role"><?php echo $admin['role'];?></option>
                    <option value="admin">Admin</option>
                    <option value="moderateur">Modérateur</option>
                    <option value="livreur">Livreur</option>
                    <option value="boss">Boss</option>
                </select>
            </td>
            <td><span class="fa fa-eye fa-lg colored see-info" data-id="<?php echo $admin['admin_id'];?>" data-name="admins"></span></td>
            <td>
                <span class="fa fa-trash fa-lg colored deleteme" data-id="<?php echo $admin['admin_id'];?>" data-name="admins"></span>
                <input type="hidden" class="myimg" value="none">
            </td>
        </tr>
        <?php endforeach; ?>
        
    </tbody>
</table>