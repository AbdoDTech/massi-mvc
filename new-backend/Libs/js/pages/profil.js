$(function () {	

	'use strict';

	/***************************************************************** 
    ************************Change Page Content***********************
    *****************************************************************/
    
    $('.profil-content').click(function(){
        var target = $(this).find('.data').data('id');
    
        $.ajax({
            url: 'Controler/profil.c.php',
            type: 'post',
            data: {getctn: target},
            beforeSend:function(){
                $('#profil-content').html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(e){
            	$('#profil-content').html(e).fadeIn();
                if(target == 'wish-list'){ addClassActive(); }
            }
        });
    });

	/***************************************************************** 
    ********************Show static information***********************
    *****************************************************************/

    $('#profil-content').on('change', '#prf-srt', function(){
        var dates = $('#prf-srt option:selected').val();
    
        $.ajax({
            url: 'Controler/profil.c.php',
            type: 'post',
            data: {getstq: dates},
            dataType: 'json',
            success: function(stq){
            	$('#stq-ord').text(stq.order);
            	$('#stq-prod').text(stq.prods);
            	$('#stq-prc').text(stq.price+' DZ');
            	$('#stq-lke').text(stq.likes);
            }
        });
    });

	/***************************************************************** 
    ********************Change Personel info**************************
    *****************************************************************/

    $('#profil-content').on('submit', '.edit-form', function(e){
    	e.preventDefault();
    	var form_data = $(this).serialize(),
    		area = $(this).find('#result');

    	$.ajax({
            url: 'Controler/profil.c.php',
            type: 'post',
            data: form_data,
        	dataType: 'json',
            beforeSend:function(){
                area.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(result){
                if(result.status == 0){
                    area.css({"background-color": "#5CB138", "color": "#FFF"});
                }else{
                    area.css({"background-color": "#ff6a6a", "color": "#FFF"});
                }
            	area.find('preloader').fadeOut(300);
            	area.delay(300).html(result.msg).fadeIn(300);
            }
        });
    });

	/***************************************************************** 
    ******************** order an old cart ***************************
    *****************************************************************/

    $('#profil-content').on('click', '.order-it', function(){
    	var id = $(this).data('id');

    	$.ajax({
            url: 'Controler/profil.c.php',
            type: 'post',
            data: {orderId: id},
            beforeSend:function(){
            	$('.pop-up').fadeIn(300).css("display", "flex");
                $('.pop-panel').css("width", "50%");
            },
            success: function(re){
            	$('#resault').html(re);
            }
        });
    });

    /***************************************************************** 
    ****************** confirm order an old cart *********************
    *****************************************************************/

    $('.pop-up').on('submit', '.order-old-cart', function(e){
        e.preventDefault();
        var form_data = $(this).serialize(),
            respons = $(this).find('#result');

        $.ajax({
            url: 'Controler/profil.c.php',
            type: 'post',
            data: form_data,
            dataType: 'json',
            beforeSend:function(){
            },
            success: function(result){
                if(result.status == 0){
                    respons.addClass('err');
                    respons.html(result.msg);
                }else if(result.status == 1){
                    var message = result.msg+result.code;
                    respons.addClass('scc');
                    respons.html(message);
                }
            }
        });
    });

	/***************************************************************** 
    ***************** edit an old cart and order it ******************
    *****************************************************************/

    $('#profil-content').on('click', '.edit-it', function(){
    	var id = $(this).data('id');

    	$.ajax({
            url: 'Controler/profil.c.php',
            type: 'post',
            data: {editOrd: id},
            beforeSend:function(){
                $('.pop-up').fadeIn(300).css("display", "flex");
                $('.pop-panel').css("width", "50%");
            },
            success: function(re){
            	$('#resault').html(re);
            }
        });
    });

    /***************************************************************** 
    ********************* view cart detail **************************
    *****************************************************************/
    $('#profil-content').on('click', '.see-it', function(){
        var id = $(this).data('id');

        $.ajax({
            url: 'Controler/profil.c.php',
            type: 'post',
            data: {seeOrder: id},
            beforeSend:function(){
                $('.pop-up').fadeIn(300).css("display", "flex");
                $('.pop-panel').css("width", "40%");
            },
            success: function(re){
                $('#resault').html(re);
            }
        });
    });

    /***************************************************************** 
    ******************** send updated data ***************************
    *****************************************************************/

    $('#resault').on('click', '#edit-for-ord', function(e){
        e.preventDefault();
        var info = [],
            trgt = $('.prod-row'),
            id = $('#resault').find('.father').val(),
            result = $('#resault');

        trgt.each(function(){
            info.push({id : $(this).find('.prd-id').val(), 
                       qnt : $(this).find('.new-qnt').val()});
        });

        result.find('#edit-cart').fadeOut(300);
        result.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
        result.css("display", "block");

        $.ajax({
            url: 'Controler/profil.c.php',
            type: 'post',
            data: {details: info, orderId: id},
            success: function(res){
                result.find('.preloader').fadeOut(300);
                result.html(res);
            }
        });
    });

	/***************************************************************** 
    ******************** sort orders by dates ************************
    *****************************************************************/

    $('#profil-content').on('change', '#ord-srt', function(){
        var dates = $('#ord-srt option:selected').val(),
        	targ = $(this).data('trg');
    
        $.ajax({
            url: 'Controler/profil.c.php',
            type: 'post',
            data: {getstq: dates, target: targ},
            beforeSend:function(){
            	$('#all-orders').html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
        	},
            success: function(stq){
            	$('#all-orders').find('.preloader').fadeOut(300, function(){
            		$('#all-orders').html(stq);
            	});
                $('.dst-page[data-page=1]').addClass('current').siblings('.dst-page').removeClass('current');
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
            prnt = $('#all-orders');
        
        $.ajax({
            url: 'Controler/'+table+'.c.php',
            type: 'post',
            data: {pagginat: page, title: title, order: order},
            beforeSend:function(){
                prnt.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(e){
                $('.preloader').fadeOut(200);
                prnt.delay(500).html(e);
                $('.dst-page[data-page='+page+']').addClass('current').siblings('.dst-page').removeClass('current');
            }
        });  
    });
});