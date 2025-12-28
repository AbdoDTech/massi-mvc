$(function(){

	'use strict';

    /***************************************************************** 
    ********************Show Element Information**********************
    *****************************************************************/

    $(document).on('click', '.see-info', function(){
        var id = $(this).data('id'),
            name = $(this).data('name');

        $.ajax({
            url: 'Controler/'+name+'.c.php',
            type: 'post',
            data: {id: id},
            beforeSend:function(){
                $('.pop-up').fadeIn(500);
                $('.pop-up #resault').html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(r){
                $('#resault').html(r);
            }
        });
    });

    /***************************************************************** 
    *********************reorder tabel resaults***********************
    *****************************************************************/

    $('.table-responsive').on('click', '.filter', function(){
        var type = $(this).data('filter'),
            order = $(this).data('order'),
            dest = $(this).siblings('input').data('name'),
            prnt = $(this).parentsUntil('#client-table').parent().parent();

        $.ajax({
            url: 'Controler/'+dest+'.c.php',
            type: 'post',
            data: {filter: type, code: order},
            beforeSend:function(){
                prnt.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(e){
                prnt.html(e);
                $('#hidden-query').val(type).data('order', order);
                $('.dst-page[data-page=1]').addClass('current').siblings().removeClass('current');
            }
        });
    });

    /***************************************************************** 
    ******************** Call for editing Form ***********************
    *****************************************************************/

    $(document).on('click', '.editme', function(){
        var desti = $(this).data('name'),
            id = $(this).data('id');

        $.ajax({
            url: 'Controler/'+desti+'.c.php',
            type: 'post',
            data: {edit: id},
            beforeSend:function(){
                $('.pop-up').fadeIn(300);
                $('#resault').html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(result){
                $('#resault').html(result);
            }
        });
    });

    /***************************************************************** 
    ********************send update informations**********************
    *****************************************************************/

    $(document).on('submit', '#edit-ele', function(e){
        e.preventDefault();
        var place = $(this).data('dest'),
            form_data = new FormData(this),
            resp = $(this).find('#form-result');

        $.ajax({
            type: 'post',
            url: 'Controler/'+place+'.c.php',
            data: form_data,
            contentType: false,
            cache: false,
            processData:false,
            dataType: 'json',
            beforeSend:function(){
                resp.removeClass('err-msg');
                resp.removeClass('scc-msg');
                resp.delay(100).html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(result){
                resp.find('.preloader').fadeOut(300)
                if(result.status == 0){
                    resp.delay(400).addClass('err-msg');
                }else if(result.status == 1){
                    resp.delay(400).addClass('scc-msg');
                }
                resp.delay(500).html(result.msg);
            }
        });
    });

    /***************************************************************** 
    ********************send update informations**********************
    *****************************************************************/

    $('#resault').on('submit', '#updatsrc', function(e){
        e.preventDefault();
        var dest = $(this).data('dest'),
            form_data = $(this).serialize(),
            resp = $(this).find('#form-result');

        $.ajax({
            url: 'Controler/'+dest+'.c.php',
            type: 'post',
            data: form_data,
            dataType: 'json',
            beforeSend:function(){
                resp.removeClass('err-msg');
                resp.removeClass('scc-msg');
                resp.delay(100).html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(result){
                resp.find('.preloader').fadeOut(300)
                if(result.status == 0){
                    resp.delay(400).addClass('err-msg');
                }else if(result.status == 1){
                    resp.delay(400).addClass('scc-msg');
                }
                resp.delay(500).html(result.msg);
            }
        });
    });

    /***************************************************************** 
    ********************Add New Element Global************************
    *****************************************************************/

    $(document).on('submit', '#newelement', function(e){
        e.preventDefault();
        var form_data = $(this).serialize(),
            dest = $(this).data('dest'),
            resp = $('#form-result');

        $.ajax({
            url: 'Controler/'+dest+'.c.php',
            type: 'post',
            data: form_data,
            dataType: 'json',
            beforeSend:function(){
                resp.removeClass('err-msg');
                resp.removeClass('scc-msg');
                resp.delay(300).html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(result){
                if(result.status == 0){
                    resp.addClass('err-msg');
                }else if(result.status == 1){
                    resp.addClass('scc-msg');
                }
                if("print" in result){
                    window.open("inc/invoices/local-sell.ivc.php", "_blank", "width=400, height=1000");
                }
                resp.find('.preloader').fadeOut(300);
                resp.delay(400).html(result.msg);
            }
        });  
    });

    /*************************** 
    * add-new element with pic * 
    ***************************/

    $(document).on('submit', '#new-ele', function(e){

        e.preventDefault();
        var place = $(this).data('dest'),
            form_data = new FormData(this),
            resp = $(this).find('#form-result');

        $.ajax({
            type: 'post',
            url: 'Controler/'+place+'.c.php',
            data: form_data,
            contentType: false,
            cache: false,
            processData:false,
            dataType: 'json',
            beforeSend:function(){
                resp.removeClass('err-msg');
                resp.removeClass('scc-msg');
                resp.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(result){
                resp.find('.preloader').fadeOut(300)
                if(result.status != 1){
                    resp.delay(400).addClass('err-msg');
                }else if(result.status == 1){
                    resp.delay(400).addClass('scc-msg');
                }
                resp.delay(500).html(result.msg);
            }
        });
    });

    /***************************************************************** 
    ********************searche Element Global************************
    *****************************************************************/

    $('#search-in').submit(function(e){
        e.preventDefault();
        var form_data = $(this).serialize(),
            dest = $(this).data('dest'),
            resp = $('#search-result');

        $.ajax({
            url: 'Controler/'+dest+'.c.php',
            type: 'post',
            data: form_data,
            beforeSend:function(){
                resp.css('padding', '1rem 0 3rem');
            },
            success: function(result){
                resp.html(result);
                resp.slideDown(300);
            }
        });  
    });

    /***************************************************************** 
    *********************pagginat table global************************
    *****************************************************************/

    $(document).on('click', '.dst-page', function(){
        if($(this).hasClass('dst-prev')){
            if($('.current').data('page') <= 1){
                var page = 1;
            }else{
                var page = $('.current').data('page') - 1;
            }
        }else if($(this).hasClass('dst-next')){
            if($('.current').data('page') >= $(this).data('max')){
                var page = $('.current').data('page');
            }else{
                var page = parseInt($('.current').data('page')) + 1;
            }
        }else{
            var page = $(this).data('page');
        }
        var query = $('#hidden-query'),
            title = query.val(),
            order = query.data('order'),
            table = query.data('table'),
            prnt = $('.pag-tab');

        $.ajax({
            url: 'Controler/'+table+'.c.php',
            type: 'post',
            data: {pagginat: page, title: title, order: order},
            beforeSend:function(){
                prnt.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(e){
                prnt.html(e);
                $('.dst-page[data-page='+page+']').addClass('current').siblings('.dst-page').removeClass('current');
            }
        });  
    });

    /*************************** 
    ****** delete element ******* 
    ***************************/

    $(document).on('click', '.deleteme', function(){
        var conf = confirm('Etes-vous sûr que vous voulez supprimer ?');
        if(conf == true) {
        var far = $(this).parent().parent(),
            table = $(this).data('name'),
            id = $(this).data('id'),
            img = $(this).next('.myimg').val();
        $.ajax({
            url: 'Controler/'+table+'.c.php',
            type: 'post',
            data: {toDel: id, pic: img},
            beforeSend:function(){
                $('.pop-up').fadeIn(300);
                $('#resault').html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(e){
                far.fadeOut(100);
                $('#resault').html(e).fadeIn(300);
                $('.pop-up').delay(2000).fadeOut(300);
            }
        });
        }
    });

    /* get notification */
    $('.user-box .my-icon').click(function(){
        var type = $(this).data('type'),
            drop = $(this).next('ul.drop-down');
        $(this).toggleClass("active").siblings().removeClass('active');
        $(this).siblings().next('ul.drop-down').hide("fast");
        $(this).find('.my-not').css('display', 'none');
        
        $.ajax({
            url: 'Controler/notification.c.php',
            type: 'post',
            data: {type: type},
            beforeSend:function(){
                drop.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
                drop.delay(100).toggle("fast");
            },
            success: function(not){
                drop.html(not);
            }
        });
    });

    /* get messages daynamicly */
    setInterval(function(){ 
        var trg = $('.my-not'),
            getNot = 'message';
        $.ajax({
            url: 'Controler/notification.c.php',
            type: 'post',
            data: {getNot: getNot},
            success: function(not){
                if(not > 0 && not < 10){
                    trg.css('display', 'inline-block');
                    trg.text(not);
                }else if(not > 9){
                    trg.css('display', 'inline-block');
                    trg.text('9+');
                }
            }
        });
    }, 300000);

});