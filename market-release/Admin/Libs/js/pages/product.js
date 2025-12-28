$(function(){
	'use strict';
    /***************************************************************** 
    ******************** Show discount panel *************************
    *****************************************************************/
    $('#resault').on('click', '#discount', function(){
    	var product = $(this).data('id'),
    		resp = $('#resault');
    	$.ajax({
            url: 'Controler/product.c.php',
            type: 'post',
            data: {product: product},
            beforeSend:function(){
                $('.in-pop').css({"width": "40%", "left": "30%"});
                resp.css("display", "block");
                resp.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(r){
            	resp.find('.preloader').fadeOut(300);
                resp.delay(400).html(r);
            }
        });
    });
    /***************************************************************** 
    ******************** discount product parice *********************
    *****************************************************************/
    /* send discount info {ajax function} */
    function sendDiscount(){
    	var form_data = $('#disc-prod').serialize(),
    		resp = $('#resault'),
    		rest = resp.find('#disc-result');
    	$.ajax({
            url: 'Controler/product.c.php',
            type: 'post',
            data: form_data,
            dataType: 'json',
            beforeSend:function(){
            	rest.removeClass('err-msg');
            	rest.removeClass('scc-msg');
                rest.delay(100).html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(result){
            	if(result.status == 1){
            		rest.addClass('scc-msg');
            	}else if(result.status == 0){
            		rest.addClass('err-msg');
            	}
            	rest.find('.preloader').fadeOut(300);
                rest.delay(400).html(result.msg);
            }
        });
    }

    /* change percentage or price when one of them changed */
    $('#resault').on('keyup', '.action-prov', function(){
    	var tar = $(this).data('tar'),
    		old = $('#old-price').val();
    	if(tar == 'price'){
    		var percent = Math.round(((old - $(this).val()) * 100) / old);
    		$('#percent').val(percent);
    	}else if(tar == 'percent'){
    		var price = Math.round(old - (($(this).val() * old) / 100));
    		$('#new-price').val(price);
    	}
    });

    /* check and send discount info */
    $('#resault').on('submit', '#disc-prod', function(e){
    	e.preventDefault();
    	var old = $(this).find('#buy-price').val(),
    		price = $(this).find('#new-price').val();
    	if(price < old){
    		var alrt = confirm('le nouveau prix que vous avez choisi est inférieur au prix d\'achat');
    		if(alrt == true){
    			sendDiscount();
    		}
    	}else{
    		sendDiscount();
    	}
    });

    /* remove discount */
    $('#resault').on('click', '#rem-discount', function(){
    	var alrt = confirm('voulez vous vraiment supprimer cette remise !!!');
    	if(alrt == true){
    		var id = $(this).data('id'),
    			rest = $('#disc-resault');
    		$.ajax({
            url: 'Controler/product.c.php',
            type: 'post',
            data: {discont: id},
            dataType: 'json',
            beforeSend:function(){
                rest.delay(100).html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(result){
            	if(result.status == 1){
            		rest.addClass('scc-msg');
            	}else if(result.status == 0){
            		rest.addClass('err-msg');
            	}
            	rest.find('.preloader').fadeOut(300);
                rest.delay(400).html(result.msg);
                setTimeout(function(){
                	$('.pop-up').fadeOut(300);
                }, 2000);
            }
        });
    	}
    });

    /* get form for add new prod from purchase */
    $('.complete').click(function(){
        var id = $(this).data('id'),
            rsps = $('.pop-up #resault');
        $('.pop-up').fadeIn(300);
        $.ajax({
            url: 'Controler/product.c.php',
            type: 'post',
            data: {theDetail: id},
            beforeSend:function(){
                rsps.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(respons){
                $('.preloader').fadeOut(200);
                rsps.delay(600).html(respons);
            }
        });
    });

});
