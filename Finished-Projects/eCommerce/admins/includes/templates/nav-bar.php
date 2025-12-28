<nav class="navbar navbar-inverse">

  <div class="container">
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#app-nav" aria-expanded="false">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand d-p" href="dashboard.php">HOME</a>
    </div>

    
    <div class="collapse navbar-collapse" id="app-nav">

      <ul class="nav navbar-nav">
        <li><a class="d-p" href="categories.php">Categories <span class="sr-only">(current)</span></a></li>
        <li><a class="d-p" href="items.php">Items </a></li>
        <li><a class="d-p" href="members.php?action=manage">members </a></li>
        <li><a class="d-p" href="comments.php?action=manage">Comments </a></li>
        <li><a class="d-p" href="#">Statistics </a></li>
        <li><a class="d-p" href="#">Logs </a></li>
      </ul>
      
      <ul class="nav navbar-nav navbar-right">
        
        <li class="dropdown">

          <a href="#" class="dropdown-toggle d-p" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><?php echo $_SESSION['UserName']?> <span class="caret"></span></a>

          <ul class="dropdown-menu">
            <li><a href="../index.php">View Shop</a></li>
            <li><a href="members.php?action=show">Profile</a></li>
            <li><a href="members.php?action=edit&userid=<?php echo $_SESSION['id'] ?>">Edit</a></li>
            <li><a href="members.php">Settinge</a></li>
            <li role="separator" class="divider"></li>
            <li><a href="logeout.php">Loge Out</a></li>
          </ul>

        </li>

      </ul>

    </div>

  </div>

</nav>