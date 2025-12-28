<?php
$id = (int)$_GET['id'];
$user = $users->checkUserProfile($id);
if($user != 1){
?>
<div class="container-fluid">
    <h2 class="page-header text-center"><i class="fa fa-fw fa-user fa-lg" style="margin-right: 10px"></i>Modifier</h2>
    <form action="controller/users.c.php?id=<?php echo $_GET['id'] ?>" method="POST" class="form-horizontal center-block" style="padding: 15px;
        background: #f8f8f8;
        margin-bottom: 15px;
        border: solid 1px #dadada;">
        <div class="form-group">
            <label for="user" class="col-sm-5 control-label text-left" style="margin-bottom: 7px;margin-left: 5px;">Nom d'utilisateur </label>
            <div class="col-sm-8">
                <input type="hidden" name="id" value="<?php echo $user['user_id'] ?>">
                <input type="text" class="form-control" value="<?php echo isset($_POST['user']) ? $_POST['user']: $user['name']; ?>" name="user" id="user" placeholder="Nome d'utilisateur">
            </div>
        </div>
        <div class="form-group">
            <label for="password" class="col-sm-5 control-label text-left" style="margin-bottom: 7px;margin-left: 5px;">Mot De Passe</label>
            <div class="col-sm-8">
                <input type="password" class="form-control" value="<?php echo isset($_POST['password']) ? $_POST['password']: null; ?>" name="password" id="password" placeholder="Mot de pass">
            </div>
        </div>

        <div class="form-group">
            <label for="confirm" class="col-sm-5 control-label text-left" style="margin-bottom: 7px;margin-left: 5px;">confirmer mot de passe</label>
            <div class="col-sm-8">
                <input type="password" class="form-control" value="<?php echo isset($_POST['confirm']) ? $_POST['confirm']: null; ?>" name="confirm" id="confirm" placeholder="confirme mot de pass">
            </div>
        </div>
            
        <div class="form-group">
            <label for="role" class="col-sm-5 control-label text-left" style="margin-bottom: 7px;margin-left: 5px;">Role</label>
            <div class="col-sm-8">
                <select class="form-control" name="role" id="role">
                    <option value="1" <?php echo ($user['position'] == TRUE ? 'selected' : NULL) ?>>Admin</option>
                    <option value="0" <?php echo ($user['position'] == FALSE ? 'selected' : NULL) ?>>Moderature</option>
                </select>
            </div>
        </div>
                       
        <div class="form-group center-block">
        <div class="col-sm-8">
            <button type="submit" name="update" class="btn btn-success btn-block" style="margin-top: 40px;">Enregistre</button>
        </div>
        </div>
        <div style="clear: both"></div>
    </form>
</div>    
<?php 
}else{
    header('location: index.php');
}