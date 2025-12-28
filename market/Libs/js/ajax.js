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

    /*$(document).on('click', '.buy-product', function(){
        var id = $(this).siblings('.his-id').data('id'),
            prd = $(this),
            countPlace = $('#ord-noti'),
            cartCount = countPlace.text(),
            msgPlace = $('#fly-msg');
        msgPlace.removeClass('err scc');

        if(prd.hasClass('active')){
            var cfm = confirm("êtes-vous sûr de vouloir retirer ce produit de votre panier");
            if(cfm == true){
                $.ajax({
                    url: 'Controler/product.c.php',
                    type: 'post',
                    data: {debuy: id},
                    dataType: 'json',
                    success: function(result){
                        if(result.status == 1){
                            var newCount = result.number > 9 ? '9+' : result.number;
                            countPlace.text(newCount);
                            msgPlace.addClass('scc').html(result.msg).animate({height: '5rem', padding: '1rem 1.6rem'}, 500).delay(3000).animate({height: '0', padding: '0px'}, 300);
                            prd.removeClass('active');
                        }else{
                            msgPlace.addClass('err').html(result.msg).animate({height: '5rem', padding: '1rem 1.6rem'}, 500);
                            msgPlace.delay(3000).animate({height: '0', padding: '0px'}, 300);
                        }
                    }
                });
            }
        }else{
            var qnt = prompt("Veuillez spécifier la quantité que vous souhaitez acheter", "0");
            if(qnt > 0){
                $.ajax({
                    url: 'Controler/product.c.php',
                    type: 'post',
                    data: {buy: id, qnt: qnt},
                    dataType: 'json',
                    success: function(result){
                        if(result.status == 1){
                            msgPlace.addClass('scc').html(result.msg).animate({height: '5rem', padding: '1rem 1.6rem'}, 500).delay(3000).animate({height: '0', padding: '0px'}, 300);
                            prd.addClass('active');
                            if(cartCount != '9+' && cartCount != 9){
                                countPlace.text(parseInt(cartCount) + 1);
                            }else if(cartCount == 9){
                                countPlace.text('9+');
                            }
                        }else{
                            msgPlace.addClass('err').html(result.msg).animate({height: '5rem', padding: '1rem 1.6rem'}, 500);
                            msgPlace.delay(3000).animate({height: '0', padding: '0px'}, 300);
                        }
                    }

                });
            }
        }
    });*/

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
    ************************Resorting  products***********************
    *****************************************************************/
    $('#sort').change( function(){
        var condition = $('#sort option:selected').val();
            if($(this).hasClass('search-sort')){
                var variable = $('.fetch-result').data('target'),
                    dest = 'search';
                $('#hidden-query').data('order', condition);
                $(".dst-page[data-page=1]").addClass('current').siblings('.dst-page').removeClass('current');
            }else if($(this).hasClass('cat-sort')) {
                var variable = $('.sous-cat.active').data('id'),
                    dest = 'category';
            }else if($(this).hasClass('offer-sort')) {
                var variable = $('.fetch-result').data('target'),
                    dest = 'offer';
                $('#hidden-query').val(condition);
                $(".dst-page[data-page=1]").addClass('current').siblings('.dst-page').removeClass('current');
            }
        
        $.ajax({
            url: 'Controler/'+dest+'.c.php',
            type: 'post',
            data: {getSort: condition,variable: variable},
            beforeSend:function(){
                $('.all-products').children().fadeOut(600);
                $('.all-products').delay(700).html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(r){
                $('.preloader').fadeOut(300);
                $('.all-products').delay(300).html(r);
                addClassActive();
            }
        });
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
    $('.not-content').on('click', '.side-prod .fa-close', function(){
        var id = $(this).parent().data("id"),
            ele = $(this).parent('.side-prod'),
            cfm = confirm('"êtes-vous sûr de vouloir retirer ce produit de votre panier"');
        if(cfm == true){
            $.ajax({
                url: 'Controler/notification.c.php',
                type: 'post',
                data: {delPrd: id},
                dataType: 'json',
                success: function(e){
                    if(e.status == 1){
                        var newCount = $('#tot-price').text() - e.price,
                            prodLenth = e.number > 9 ? '9+' : e.number;
                        $('#tot-price').text(newCount);
                        $('#ord-noti').text(prodLenth);
                        ele.slideUp(300);
                        $('.his-id[data-id="'+id+'"]').siblings('.buy-product').removeClass('active');
                    }
                }
            });
        }
    });
});	