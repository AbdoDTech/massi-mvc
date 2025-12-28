<?php
if(is_string($newProduct)){
    echo $newProduct;
}else{ ?>
    <div class="table-instraction dark-shad">
        <h3>Produits Pas Encore Publiés</h3>
        <p>*)Vous devez terminer le processus de saisie des informations pour pouvoir publier ces produits dans l'interface client.</p>
        <p>*)Cliquez sur l'icon {+} dans le tableau et entrez les informations nécessaires.</p>
    </div>
    <table class="table table-hover" id="client-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Code-Barre<i class="fa fa-caret-down fa-lg"></i></th>
                <th class="filter">Quantitie<i class="fa fa-caret-down fa-lg"></i></th>
                <th class="filter">Prix Achat<i class="fa fa-caret-down fa-lg"></i></th>
                <th class="filter">Prix Total<i class="fa fa-caret-down fa-lg"></i></th>
                <th colspan="2">Option</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $x = 1;
            foreach ($newProduct as $prod):
            ?>
                <tr class="slided-col">
                    <td><?php echo $x++; ?></td>
                    <td><?php echo $prod['code_bar'];?></td>
                    <td><?php echo $prod['quantitie']?> Piece</td>
                    <td><?php echo $prod['unit_price'];?>.00 DA</td>
                    <td><?php echo $prod['total_price'];?>.00 DA</td>
                    <td><span class="fa fa-plus fa-lg colored complete" data-id="<?php echo $prod['detail_id'];?>"></span></td>
                    <?php if($_SESSION['admin']['position'] === 'boss'){ ?>
                    <td>
                        <span class="fa fa-trash fa-lg colored deleteme" data-id="<?php echo $prod['detail_id'];?>" data-name="product"></span>
                        <input type="hidden" class="myimg" value="none">
                    </td>
                    <?php } ?>
                </tr>
            <?php 
            endforeach; ?>
        </tbody>
    </table>
<?php } ?>