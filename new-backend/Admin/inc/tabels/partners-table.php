<table class="table table-hover" id="client-table">
    <thead>
        <tr>
            <th>#</th>
            <th class="filter" data-filter="partner_name" data-order="<?php echo $order?>">Nom<i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="partner_brand" data-order="<?php echo $order?>">La Marque <i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="partner_level" data-order="<?php echo $order?>">Niveau<i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="add_date" data-order="<?php echo $order?>">Date D'ajoute<i class="fa fa-caret-down fa-lg"></i></th>
            <th class="filter" data-filter="duration" data-order="<?php echo $order?>">Durée De Publicité<i class="fa fa-caret-down fa-lg"></i></th>
            <th colspan="2">Option</th>
            <input type="hidden" data-name="partners">
        </tr>
    </thead>

    <tbody>
        <?php
        foreach ($AllPartners as $partner):
            $level = $partner['partner_level'] == 1 ? 'Partenair Officiel' : 'Partenair Semple';
        ?>
            <tr class="slided-col">
                <td><?php echo $i++; ?></td>
                <td><?php echo $partner['partner_name'];?></td>
                <td><?php echo $partner['partner_brand']?></td>
                <td><?php echo $level;?></td>
                <td><?php echo $partner['add_date'];?></td>
                <td><?php echo $partner['duration'];?></td>
                <td><span class="fa fa-edit fa-lg colored editme" data-id="<?php echo $partner['partner_id'];?>" data-name="partners"></span></td>
                <td>
                    <span class="fa fa-trash fa-lg colored deleteme" data-id="<?php echo $partner['partner_id'];?>" data-name="partners"></span>
                    <input type="hidden" class="myimg" value="<?php echo $partner['partner_logo'];?>">
                </td>
            </tr>
        <?php 
        endforeach; ?>
    </tbody>
</table>