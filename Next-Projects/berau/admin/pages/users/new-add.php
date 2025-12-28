<div class="container-fluid">
    <?php
    if(isset($_GET['err'])){
        $val = $_GET['err'];
        $info = $_GET['err'] == 0 ? 'success' : 'danger';
        $texts = '';
        switch ($val) {
            case '0':
                $texts = 'Utilisateur Ajouter';
                break;
            case '1':
                $texts = 'Entre Le Nom d\'utilisateur';
                break;
            case '2':
                $texts = 'Entre Le mot de pass';
                break;
            case '3':
                $texts = 'Le Nom d\'utilisateur Exist';
                break;
            case '4':
                $texts = 'Local Probleme';
                break; }?>

        <div class="col-sm-12 main" style="padding: 0">
            <div class="alert alert-<?php echo $info; ?> alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span></button>
                <strong><?php echo $texts; ?> </strong>
            </div>
        </div>

    <?php } ?>

    <!--New-add Form-->

    <h2 class="page-header text-center"><i class="fa fa-fw fa-user-plus fa-lg" style="margin-right: 10px"></i>Ajouter Nouveau Utilisateur</h2>
    <form action="controller/users.c.php" method="POST" class="form-horizontal center-block" style="padding: 15px;
        background: #f8f8f8;
        margin-bottom: 15px;
        border: solid 1px #dadada;">
        <div class="form-group center-block">
        <label for="user" class="col-sm-5 control-label text-left" style="margin-bottom: 7px;margin-left: 10px">Nom d'utilisateur </label>
        <div class="col-sm-8">
            <input type="text" class="form-control" name="username" id="user" placeholder="Nome d'utilisateur" required="required">
        </div>
        </div>
        <div class="form-group center-block">
        <label for="password" class="col-sm-5 control-label text-left" style="margin-bottom: 7px;margin-left: 10px">Mot de passe</label>
        <div class="col-sm-8">
            <input type="password" class="form-control" name="password" id="password" placeholder="Mot de pass" required="required">
        </div>
        </div>
            
        <div class="form-group center-block">
        <label for="role" class="col-sm-5 control-label text-left" style="margin-bottom: 7px;margin-left: 10px">Role</label>
        <div class="col-sm-8">
            <select class="form-control" name="role" id="role" required="required">
                <option value="1">Admin</option>
                <option value="0">Moderateur</option>
            </select>
        </div>
        </div>
            
            
        <div class="form-group center-block">
        <div class="col-sm-8">
            <button type="submit" name="new-add" class="btn btn-success btn-block" style="margin-top: 40px;">Enregistre les modéfication</button>
        </div>
        </div>
    </form>
</div>