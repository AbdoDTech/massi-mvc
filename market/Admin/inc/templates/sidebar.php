<div id="sidebar-holder" class="darker-shad sidebar-none">

    <ul class="sidebar-list collapsed" id="sidebar" data-active="<?php echo $my_page_name;?>">
        <!-- dashboard Links ***Nav-Level-1*** -->
        <a href="?content=main-page">
            <li class="sidebar-ele" data-name="main-page"><i class="fa fa-dashboard fa-fw"></i><span class="link-text"> Dashboard</span></li>
        </a>
        <!-- layout Links ***Nav-Level-1*** -->
        <a href="?content=clients">
            <li class="sidebar-ele" data-name="clients"><i class="fa fa-users fa-fw"></i><span class="link-text"> Clients</span></li>
        </a>
        <!-- Orders Links ***Nav-Level-1*** -->
        <a href="?content=orders">
            <li class="sidebar-ele" data-name="orders"><i class="fa fa-shopping-cart fa-fw"></i><span class="link-text"> Commandes</span></li>
        </a>
        <!-- Orders Links ***Nav-Level-1*** -->
        <a href="?content=sells">
            <li class="sidebar-ele" data-name="sells"><i class="fa fa-shopping-basket fa-fw"></i><span class="link-text"> Vent Local</span></li>
        </a>
        <!-- Product Links ***Nav-Level-1*** -->
        <a href="?content=product">
            <li class="sidebar-ele" data-name="product"><i class="fa fa-tags fa-fw"></i><span class="link-text"> Produits</span></li>
        </a>
        <!-- Categories Links ***Nav-Level-1*** -->
        <a href="?content=category">
            <li class="sidebar-ele" data-name="category"><i class="fa fa-sitemap fa-fw"></i><span class="link-text"> Catgories</span></li>
        </a>
        <!-- suggestions Links ***Nav-Level-1*** -->
        <a href="?content=purchase">
            <li class="sidebar-ele" data-name="purchase"><i class="fa fa-truck fa-fw"></i><span class="link-text"> Achat</span></li>
        </a>
        <!-- Logout Link ***Nav-Level-*** -->
        <a href="?content=sources">
            <li class="sidebar-ele" data-name="sources"><i class="fa fa-bookmark fa-fw"></i><span class="link-text"> Fournisseur</span></li>
        </a>
        <?php if($_SESSION['admin']['position'] === 'boss'){ ?>
        <!-- layout Links ***Nav-Level-1*** -->
        <a href="?content=admins">
            <li class="sidebar-ele" data-name="admins"><i class="fa fa-user fa-fw"></i><span class="link-text"> Admins</span></li>
        </a>
        <!-- Logout Link ***Nav-Level-*** -->
        <a href="?content=partners">
            <li class="sidebar-ele" data-name="partners"><i class="fa fa-handshake-o fa-fw"></i><span class="link-text"> partenaire</span></li>
        </a>
        <!-- layout Links ***Nav-Level-1*** -->
        <a href="?content=messages">
            <li class="sidebar-ele" data-name="messages"><i class="fa fa-inbox fa-fw"></i><span class="link-text"> Messages</span></li>
        </a>
        <?php } ?>
        
        <!-- Commente Links ***Nav-Level-1*** -->
        <a href="?content=setting">
            <li class="sidebar-ele" data-name="setting"><i class="fa fa-cog fa-fw"></i><span class="link-text"> paramètre</span></li>
        </a>
    </ul>
</div>