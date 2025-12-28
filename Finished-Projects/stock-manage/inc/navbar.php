<nav class="navbar navbar-expand navbar-dark bg-dark static-top">
  <button class="btn btn-link btn-sm text-white order-1 order-sm-0" id="sidebarToggle" href="#">
    <i class="fas fa-bars"></i>
  </button>

  <!-- Navbar -->
  <ul class="navbar-nav list-user">

    <li class="nav-item dropdown no-arrow">
      <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <span style="margin-right: 3px"><?php echo $_SESSION['user']['username'] ?></span><i class="fas fa-user-circle fa-fw"></i>
      </a>
      <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
        <a class="dropdown-item" href="#">Parametre</a>
        <a class="dropdown-item" href="#">Profil</a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="index.php?logout=yes">Deconexion</a>
      </div>
    </li>
  </ul>

</nav>