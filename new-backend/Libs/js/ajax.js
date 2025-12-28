$(function () {	

	'use strict';

    /***************************************************************** 
    **************** get loved and buyed products ********************
    *****************************************************************/
    $(window).on('load', addClassActive());

	/***************************************************************** 
    ********************Show Product Information**********************
    *****************************************************************/
    $(document).on('click', '.see-product', function(){
        var id = $(this).siblings('.his-id').data('id');

        $.ajax({
            url: 'Controler/product.c.php',
            type: 'post',
            data: {getInf: id},
            beforeSend:function(){
                $('.pop-panel').addClass('show-pop');
                $('.pop-up').fadeIn(500).css('display', 'flex');
                $('#resault').html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(r){
                $('.preloader').delay(500).fadeOut('', function () {
                    $('.preloader').replaceWith(r);
                    $('.product-hor').hide().fadeIn(500);
                });
            }
        });
    });

    /*****************************************************************
    ************** Save or remove Product from cart ******************
    *****************************************************************/
    $(document).on('click', '.buy-product', function(){
        var id = $(this).siblings('.his-id').data('id');
        if($(this).hasClass('active')){
            $('#resault').load('inc/forms/remove-prod.html', function(){
                $('.delete-prod .prod-id').val(id);
                $('.pop-panel').addClass('remove-pop');
                $('.pop-up').fadeIn(500).css('display', 'flex');
            });
        }else {
            $('#resault').load('inc/forms/select-qnt.html', function(){
                $('.select-qnt .prod-id').val(id);
                $('.pop-panel').addClass('qnt-pop');
                $('.pop-up').fadeIn(500).css('display', 'flex');
            });
        }
    });

    $('#resault').on('click', '#add-to-cart', function(){
        var id = $(this).siblings('.prod-id').val(),
            qnt = $(this).prev('.qnt-inpt').find('input').val(); 

        $.ajax({
            url: 'Controler/product.c.php',
            type: 'post',
            data: {buy: id, qnt: qnt},
            dataType: 'json',
            success: function(result){
                if(result.status == 1){                
                    increamCartIcon();
                    productAddedToCart(id, result.msg, 'scc');
                    if($('.payment').length > 0){
                        addHorizontalProduct(result.product, id);
                        changeOrderPrice(result.product['total_price']);
                    }
                }else{
                    productAddedToCart(id, result.msg, 'err');
                }
            }
        });
    });

    $('#resault').on('click', '#remove-from-cart', function(){
        var id = $(this).siblings('.prod-id').val();
        $.ajax({
            url: 'Controler/product.c.php',
            type: 'post',
            data: {debuy: id},
            dataType: 'json',
            success: function(result){
                if(result.status == 1){
                    productRemovedFromCart(id, result.msg, 'scc');
                    dicreamCartIcon(result.number);
                    if($('.payment').length > 0){
                        removeHorProduct(result.id);
                        changeOrderPrice(-parseInt(result.price));
                    }
                }else {
                    productRemovedFromCart(id, result.msg, 'err');
                }
            }
        });
    });

    /***************************************************************** 
    *********************** love this product ************************
    *****************************************************************/
    $(document).on('click', '.love-product', function(){
        if($(this).hasClass('active')){
            var id = $(this).siblings('.his-id').data('id'),
                msgPlace = $('#fly-msg'),
                prd = $(this);

            msgPlace.removeClass('err scc');

            $.ajax({
                url: 'Controler/product.c.php',
                type: 'post',
                data: {hate: id},
                dataType: 'json',
                success: function(result){
                    if(result.status == 1){
                        prd.removeClass('active');
                        if(prd.hasClass('p-tbl')){
                            prd.parent('.table-prodect').fadeOut(300);
                        }
                    }else{
                        msgPlace.addClass('err').html(result.msg).animate({height: '5rem', padding: '1rem 1.6rem'}, 500);
                        msgPlace.delay(3000).animate({height: '0', padding: '0px'}, 300);
                    }
                }
            });
        }else{
            var id = $(this).siblings('.his-id').data('id'),
                msgPlace = $('#fly-msg'),
                prd = $(this);

            msgPlace.removeClass('err scc');

            $.ajax({
                url: 'Controler/product.c.php',
                type: 'post',
                data: {love: id},
                dataType: 'json',
                success: function(result){
                    if(result.status == 1){
                        prd.addClass('active');
                    }else{
                        msgPlace.addClass('err').html(result.msg).animate({height: '5rem', padding: '1rem 1.6rem'}, 500);
                        msgPlace.delay(3000).animate({height: '0', padding: '0px'}, 300);
                    }
                }
            });
        }
    });

    /***************************************************************** 
    ***********************fetch notification info********************
    *****************************************************************/
    $('.client-cart').click(function(){ 
        var parent = $('.c-info-box .order');
        if($(this).not('.active')){
            var prnt = parent.find('.not-content'),
                client = parent.data("user");

            $.ajax({
                url: 'Controler/notification.c.php', 
                type: 'post',
                data: {user: client},
                success: function(e){
                    prnt.html(e);
                }
            });
        }
    });

    /***************************************************************** 
    **********************delete product form cart********************
    *****************************************************************/
    $('.check-order').on('click', '.side-prod .fa-close', function(){
        var id = $(this).parent('.side-prod').data('id');
        $('#resault').load('inc/forms/remove-prod.html', function(){
            $('.delete-prod .prod-id').val(id);
            $('.pop-panel').addClass('remove-pop');
            $('.pop-up').fadeIn(500).css('display', 'flex');
        });
    });

    /***************************************************************** 
    *********************** filtering products ************************
    *****************************************************************/
    /* add filter to filters bar and filter search */
    $('.filter').click(function(){
        var type = $(this).data('type'),
            value = $(this).parent().text(),
            action = $(this).data('action');

        if($(this).prop('checked')){
            addFilterToBar(type, action, value);
        }else {
            removeFilterFromBar(action);
        }

        /* select filters and send ajax request */
        var query = selctFilters();
        sendFiltringRequest(query);
    });

    /* remove a filter and show result */
    $(document).on('click', '.fa-close', function(){
        var ele = $(this).parent(),
            type = ele.data('type'),
            value = ele.data('val');

        removeFilterFromBar(value);
        $('.filter[data-action='+value+']').prop('checked', false);

        /* select filters and send ajax request */
        var query = selctFilters();
        sendFiltringRequest(query);
    });
});	