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
        ?>
    </header>

    <section class="payment">
        <div class="left-side">
            <div class="payment-info">
                <div class="payment-info-head br br-rd text-left">
                    <h3>SVP Entre vous information personel</h3>
                </div>
                <div class="payment-info-body br br-rd">
                    <?php include_once 'inc/forms/payment-form.php'; ?>
                </div>
            </div>
            <div class="suggestion">
                <div class="seggestion-head br br-rd">
                    <h3>vous n'avez pas oublié quelque chose ?? 
                        <span class="fa fa-repeat fa-lg" id="load-segstn"></span>
                    </h3>
                </div>
                <input type="hidden" value="yes" id="for-pay">
                <div class="seggestion-body br br-rd">
                    <?php
                    foreach($suggestion as $product):
                        require 'inc/panels/product-p.php';
                    endforeach;    
                    ?>
                </div>
            </div>    
        </div>
        <div class="order-info">
            <div class="global-Info br br-rd order-panel">
                <p>
                    <span class="text-left">Prix Des Prodiuts : </span>
                    <span class="text-right" id="prod-price" data-prc="<?php echo $allProduct['father']['t-price'];?>"><?php echo $allProduct['father']['t-price']; ?>DA</span>
                </p>
                <p>
                    <span class="text-left">Prix De L'ivraison : </span>
                    <span class="text-right" id="del-price" data-prc="<?php echo $delivry; ?>"><?php echo $delivry; ?>DA</span>
                </p>
                <p>
                    <span class="text-left">Prix Total : </span>
                    <span class="text-right" id="tot-price" data-prc="<?php echo $tprice; ?>"><?php echo $tprice; ?>DA</span>
                </p>         
            </div>
            <div class="order-panel prods br br-rd">
                <div class="holder" id="check-order"> 
                    <?php
                        $allProd = $allProduct['rsp'];
                        foreach($allProd as $prod){
                            echo '<div class="side-prod br br-rd" data-id="'.$prod['id'].'">
                                    <i class="fa fa-close fa-sm"></i>
                                    <div class="side-prod--caption">
                                        <img src="Admin/uplaod/product/'.$prod['imag'].'" class="squar-img">
                                    </div>
                                    <div class="side-prod--info">
                                        <span class="text-left side-prod--title">><strong>'.$prod['name'].'</strong> </span>
                                        <span class="text-left side-prod--desc">><strong id="name">'.$prod['desc'].'</strong> </span>
                                        <span class="text-left side-prod--quanti">> Quantitie Commande : <span id="qnt">'.$prod['qnt'].'</span> Piece</span>
                                        <span class="text-left side-prod--price">> Prix Total : <span id="price">'.$prod['price'].'</span> DA</span>
                                        <input class="real-id" type="hidden" value="'.$prod['r_id'].'" />
                                    </div>
                                </div>';
                        }
                    ?>
                </div>
                <span class="btn btn--green mod-btn dark-shad" id="mdf-prd">Modifie</span>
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
    header('location: index.php');
    die();
}

?>