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
                var clas = e.status == 0 ? 'err' : 'scc';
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
    *********************modifie products details*********************
    *****************************************************************/

    $('#mdf-prd').click(function(){
        var prod = [],
            target = $('#check-order').children('.side-prod');

        target.each(function(){
            prod.push({id : $(this).data('id'), 
                       qnt : $(this).find('#qnt').text(), 
                       name : $(this).find('#name').text()});
        });
        
        $.ajax({
            url: 'Controler/payment.c.php',
            type: 'post',
            data: {prod: prod},
            beforeSend:function(){
                $('#resault').empty();
                $('.pop-panel').addClass('edit-cart').removeClass('show-pop qnt-pop remove-pop');
                $('.pop-up').fadeIn(300).css("display", "flex");
            },
            success: function(e){
                $('#resault').html(e);
                prod = '';
                target = '';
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
            info.push({
                id : $(this).find('.prd-id').val(), 
                qnt : $(this).find('.new-qnt').val()
            });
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
                loadCartModification(e);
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
});