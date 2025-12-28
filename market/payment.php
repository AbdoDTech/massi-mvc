<?php 
/* include html header and init file */
include_once 'inc/templates/header.php';
$ord = $orders->selectOrder($client_id);
$exisitOrd = $ord == 0 ? 0 : $orders->selectDetail($ord['temp_id']);
if($exisitOrd > 0){
    $email = '';
    $name = '';
    $phone = '';
    $adress = '';
    if(isset($_SESSION['user'])){
        $email = $_SESSION['user']['email'];
        $name = $_SESSION['user']['first_name'];
        $phone = $_SESSION['user']['phone'];
        $adress = $_SESSION['user']['adress'];
    }
    $allProduct = $cart->fetchNotification($client_id);
    $delivry = 200;
    $tprice = $allProduct['father']['t-price'] + $delivry;

    $condition = "WHERE prod_quanti != 0 ORDER BY RAND() LIMIT 6";
    $suggestion = $product->selectProducts($condition);

    ?>
    <body><!-- ***** Preloader Start ***** -->
    <div id="preloader">
        <div class="mosh-preloader"></div>
    </div>

    <!-- start landing section -->
    <header class="header-sec">
        <?php
        include_once 'inc/templates/uperbar.php'; 
        include_once 'inc/templates/navbar.php';
        include_once 'inc/templates/bottombar.php';
        ?>
    </header>

    <section class="payment fx sb container">
        <div class="payment-info">
            <div class="personal-info">
                <h3 class="row-title">Information Personal <p class="title-desc">SVP Entre vous information personel</p></h3>
                <div class="note">
                    <h4 class="note-head">NOTE !!!<i class="fa fa-chevron-up fa-lg hide"></i></h4>
                    <ul class="dynamic-part" data-status="visible">
                        <li class="note-content">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum vero minus, error, sapiente minima veritatis vitae consectetur harum! In, quae!
                        </li>
                        <li class="note-content">
                            Lorem ipsum dolor sit, amet consectetur adipisicing elit. At impedit cumque esse odit illo non cupiditate tempore. Ducimus.
                        </li>
                        <li class="note-content">
                            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Culpa beatae maiores tempora quo saepe quasi ab? Mollitia officia asperiores corrupti unde vel velit.
                        </li>
                    </ul>
                </div>
                <?php include_once 'inc/forms/payment-form.php'; ?>
            </div>
            <div class="suggestion">
                <h3 class="row-title">
                    suggestion
                    <i class="fa fa-repeat fa-lg br-rd" id="load-segstn"></i> 
                    <p class="title-desc">vous n'avez pas oublié quelque chose ??</p>
                </h3>
                <input type="hidden" value="yes" id="for-pay">
                <div class="suggestion-body fx">
                    <?php
                    foreach($suggestion as $product):
                        require 'inc/panels/product-p.php';
                    endforeach;    
                    ?>
                </div>
            </div>    
        </div>
        <div class="order-info br-rd">
            <div class="global-Info order-panel">
                <p class="fx sb">
                    <span class="text-left">Prix Des Prodiuts : </span>
                    <span class="text-right" id="prod-price" data-prc="<?php echo $allProduct['father']['t-price'];?>"><?php echo $allProduct['father']['t-price']; ?> DA</span>
                </p>
                <p class="fx sb">
                    <span class="text-left">Prix De L'ivraison : </span>
                    <span class="text-right" id="del-price" data-prc="<?php echo $delivry; ?>"><?php echo $delivry; ?> DA</span>
                </p>
                <p class="fx sb">
                    <span class="text-left">Prix Total : </span>
                    <span class="text-right" id="tot-price" data-prc="<?php echo $tprice; ?>"><?php echo $tprice; ?> DA</span>
                </p>         
            </div>
            <div class="order-panel prods br br-rd">
                <div class="holder" id="check-order">
                    <?php
                        $allProd = $allProduct['rsp'];
                        foreach($allProd as $prod){
                            echo '<div class="side-prod br-3 br-rd fx" data-id="'.$prod['id'].'">
                                    <i class="fa fa-close fa-sm"></i>
                                    <div class="side-prod--caption">
                                        <img src="Admin/uplaod/product/'.$prod['imag'].'" class="res-img">
                                    </div>
                                    <div class="side-prod--info">
                                        <span class="info-row side-prod--title">><strong>'.$prod['name'].'</strong> </span>
                                        <span class="info-row side-prod--desc">><strong id="name">'.$prod['desc'].'</strong> </span>
                                        <span class="info-row side-prod--quanti">> Quantitie Commande : <span id="qnt">'.$prod['qnt'].'</span> Piece</span>
                                        <span class="info-row side-prod--price">> Prix Total : <span id="price">'.$prod['price'].'</span> DA</span>
                                    </div>
                                </div>';
                        }
                    ?>
                </div>
                <span class="btn btn-main mod-btn btn-bk dark-shad" id="mdf-prd">Modifie</span>
            </div>
        </div>
    </section>

    <!-- Interactive POP-UP show user info -->
    <div class="pop-up">
        <div class="in-pop br br-rd">
            <span class="close"> <i class="fa fa-close fa-lg colored"></i></span>
            <div id="resault"></div>
        </div>
    </div>
    <!-- fly message -->
    <div id="fly-msg" class="br-rd"></div>
    <?php
    /******* include the footer *******/
    include_once 'inc/templates/footer.php';
}else {
    header('location: index');
    die();
}

?>