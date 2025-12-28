$(function () { 

    'use strict';

    /***************************************************************** 
    **********************send order to admin side********************
    *****************************************************************/

    $('#set-order').submit(function(e){
        e.preventDefault();
        var form_data = $(this).serialize();
        var respond = $(this).find('#result');
        respond.removeClass('err');
        respond.removeClass('scc');
        $.ajax({
            url: 'Controler/payment.c.php',
            type: 'post',
            data: form_data,
            dataType: 'json',
            beforeSend:function(){
                respond.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(e){
                var clas = e.status === 0 ? 'err' : 'scc';
                respond.find('.preloader').fadeOut(300);
                respond.addClass(clas);
                respond.html(e.msg);
                if(e.status == 1){
                    setTimeout(function(){
                            window.location.href = "profil.php";
                    }, 2000);
                }
            }
        });
    });

    /***************************************************************** 
    *********************modifie the product detail*******************
    *****************************************************************/

    $('#mdf-prd').click(function(){
        var prod = [],
            target = $(this).siblings('#check-order').children('.side-prod'); 
        target.each(function(){
            prod.push({id : $(this).data('id'), 
                       detailId : $(this).find('.real-id').val(),
                       qnt : $(this).find('#qnt').text(), 
                       name : $(this).find('#name').text() });
        });
        $.ajax({
            url: 'Controler/payment.c.php',
            type: 'post',
            data: {prod: prod},
            beforeSend:function(){
                $('#resault').empty();
                $('.pop-up').fadeIn(300);
            },
            success: function(e){
                $('#resault').html(e);
            }
        });

    });

    /***************************************************************** 
    *********************store cart modification**********************
    *****************************************************************/

    $('#resault').on('click', '.btn-edit', function(e){
        e.preventDefault();
        var info = [],
            trgt = $('.prod-row');
        trgt.each(function(){
            info.push({id : $(this).find('.prd-id').val(), 
                       detailId : $(this).find('.detailId').val(),
                       qnt : $(this).find('.new-qnt').val()});
        });

        $.ajax({
            url: 'Controler/payment.c.php',
            type: 'post',
            data: {info: info},
            dataType: 'json',
            beforeSend:function(){
                $('#resault').html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(e){
                $('.pop-up').fadeOut(300);
                $('#check-order').html(e.content);
                $('#prod-price').text(e.prices['temp_price']+'DA');
                $('#prod-price').data('prc', e.prices['temp_price']);
                var total = parseInt(e.prices['temp_price']) + parseInt($('#del-price').data('prc'));
                $('#tot-price').text(total+'DA');
                $('#tot-price').data('prc', total);
            }
        });
    });

    /***************************************************************** 
    ********************load suggestions for client*******************
    *****************************************************************/

    $('#load-segstn').click(function(){
        var target = 'new-products';
        $.ajax({
            url: 'Controler/payment.c.php',
            type: 'post',
            data: {target: target},
            beforeSend:function(){
                $('.seggestion-body').html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>').fadeIn(600);
            },
            success: function(e){
                $('.seggestion-body').html(e).fadeIn(600);
                addClassActive();
            }
        });
    });

    /***************************************************************** 
    ***************delete product form cart payment page**************
    *****************************************************************/

    $('.prods').on('click', '.side-prod .fa-close', function(){
        var id = $(this).parent().data("id"),
            ele = $(this).parent('.side-prod');
        $.ajax({
            url: 'Controler/notification.c.php',
            type: 'post',
            data: {delPrd: id},
            dataType: 'json',
            success: function(e){
                if(e.status == 1){
                    var tot = e.price + parseInt($('#del-price').data('prc')),
                    newCount = e.number > 9 ? '9+' : e.number;
                    $('#prod-price').text(e.price+'DA').attr('data-prc', e.price);
                    $('#tot-price').text(tot+'DA').attr('data-prc', tot);
                    $('#ord-noti').text(newCount);
                    ele.slideUp(300);
                }
            }
        });
    });
});