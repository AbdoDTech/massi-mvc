<div class="container-fluid">
<?php if(isset($_GET['result'])){ 
    $result = $_GET['result'] == 'succ' ? 'success' : 'danger';
    $result1 = $_GET['result'] == 'succ' ? 'Modification Enregistre' : 'Votre Modification sont pas Enregistre';
?>
    <div class="col-sm-12 main" style="padding: 0">
        <div class="alert alert-<?php echo $result; ?> alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span></button>
            <strong><?php echo $result1; ?> </strong>
        </div>
    </div>    
<?php }?>
	<h2 class="page-header text-center"><i class="fa fa-fw fa-users fa-lg" style="margin-right: 10px"></i>Tableau d'utilisateur</h2>
    <div class="text-right" style="padding-bottom: 15px;"><a href="index.php?action=users&section=new-add"><i class="fa fa-fw fa-plus"></i>Ajouter Nouveau Utilisateur</a></div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Nom </th>
                    <th class="text-center">Voir</th>
                    <th class="text-center">Role</th>
                    <th class="text-center">Modification</th>
                    <th class="text-center">Suprime</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $Allusers = $users->getAllUsers("ORDER BY `user_id` DESC LIMIT 10");
                    $i = 1;
                    foreach ($Allusers as $user):
                ?>
                <tr class="text-center">
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $user['name'];?></td>
                    <td><a href="index.php?action=users&section=one&id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-info">voir</a></td>
                    <td><a href="#" class="btn btn-sm btn-<?php echo ($user['position'] == TRUE ? 'info' : 'primary') ?>"><?php echo ($user['position'] == TRUE ? 'Admin' : 'Modérateur') ?></a></td>
                    <td><a href="index.php?action=users&section=edit&id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-warning">Modifie</a></td>
                    <td><a href="controler/users.c.php?action=delete&id=<?php echo $user['user_id']; ?>" class="confirm btn btn-sm btn-danger">Suprime</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div style="clear: both;"></div>
    </div>    
</div>