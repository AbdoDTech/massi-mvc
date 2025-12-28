$(function(){
	'use strict';

    /*****************************************************************
    ******************** validate client orders **********************
    *****************************************************************/
    $('#resault').on('click', '.order-action', function(){
        var id = $(this).data('id'),
            action = $(this).data('action'),
            resp = $('#action-result');

        $.ajax({
            url: 'Controler/orders.c.php',
            type: 'post',
            data: {reaction: action, order: id},
            dataType: 'json',
            beforeSend:function(){
                resp.removeClass('scc-msg err-msg');
                resp.delay(100).html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(result){
                $('.preloader').fadeOut(300);
                if(result.status == 1){
                    resp.addClass('scc-msg');
                    $('.new-orders li[data-id='+id+']').fadeOut(300);
                }else if(result.status == 0){
                    resp.addClass('err-msg');
                }
                if("print" in result){
                    window.open("inc/invoices/online-sell.ivc.php", "_blank", "width=400, height=1000");
                }
                resp.delay(500).html(result.msg);
            }
        });
    });
    /* bring new element panel */
    $('.new-link').click(function(){
    	var link = $(this).data('panel');

    	$.ajax({
    		url: 'Controler/main-page.c.php',
            type: 'post',
            data: {panel: link},
            beforeSend:function(){
                $('.pop-up').fadeIn(300);
            },
            success: function(result){
            	$('#resault').html(result);
	        }
    	}); 
    });

    /* bring new orders dynamic */
    setInterval(function(){ 
        var orders = parseInt($('.new-orders-ex .new-order').length) + parseInt($('.new-orders-st .new-order').length);
        if(orders < 20){
            var getOrder = 20 - orders,
                id = [];
            $('.order-ex').each(function(){
                id.push($(this).data('id'));
            });
            $('.order-st').each(function(){
                id.push($(this).data('id'));
            });
            $.ajax({
                url: 'Controler/main-page.c.php',
                type: 'post',
                data: {getOrder: getOrder, exist: id},
                dataType: 'json',
                success: function(rslt){
                    $('.new-orders-ex').append(rslt.express);
                    if(rslt.status == 2){
                        $('.new-orders-st').append(rslt.standard);
                    }
                }
            }); 
        }
    }, 60000);

    /*****************************************************************
    ******************** filter statistic by date ********************
    *****************************************************************/
    $('#sort').change(function(){
        var trg = $('#sort option:selected').val();

        $.ajax({
            url: 'Controler/main-page.c.php',
            type: 'post',
            data: {dateFilter: trg},
            beforeSend:function(){
                $('.stq-panels').html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(result){
                $('.preloader').fadeOut(200);
                $('.stq-panels').delay(600).html(result);
            }
        });
    });

    /*****************************************************************
    *********************** start new purchase ***********************
    *****************************************************************/
    $(document).on('blur', '#prod-num', function(){
        var prods = $(this).val();
        $.ajax({
            url: 'Controler/purchase.c.php',
            type: 'post',
            data: {prodsIn: prods},
            beforeSend:function(){
                $('.product-side').html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(rslt){
                $('.product-side').html(rslt);
            }
        });
    });

    /* purchase counter */
    $(document).on('change', '.buy', function(){
        var inpt = $('#all'),
            buy = $(this).val(),
            qnt = $('.qnt-'+$(this).data('num')).val(),
            tot = inpt.val(),
            price = parseInt(buy * qnt) + parseInt(tot);
        inpt.val(price);
    });

    /*****************************************************************
    *********************** start live orderin ***********************
    *****************************************************************/
    $(document).on('submit', '#prepar-prod', function(e){
        e.preventDefault();
        var form_data = $(this).serialize();

        $.ajax({
            url: 'Controler/sells.c.php',
            type: 'post',
            data: form_data,
            dataType: 'json',
            success: function(rslt){
                if(rslt.status == 1){
                    $('.selected-prods').append(rslt.prod);
                    $('.cod-bar').val('').focus();
                    $('.quant').val('1');
                    var price = parseInt($('#t-price').data('price')) + parseInt(rslt.price);
                    $('#t-price').val(price+'.00DA').data('price', price);
                    $('#counter').val( function(i, oldval) { return ++oldval; });
                    $('#counter-1').val( function(i, oldval) { return ++oldval; });
                }else if(rslt.status == 0){
                    $('.work-section').append(rslt.content);
                    $('.cod-bar').val('').focus();
                    $('.fly-err').delay(1000).fadeOut(300);
                }
            }
        });
    });

    $(document).on('blur', '.prod-qnt', function(){
        var ele = $(this),
            prix = ele.next('.prod-prix'),
            tPrice = $('#t-price'),
            clean = tPrice.data('price') - prix.data('price'),
            newprix = prix.data('unit') * ele.val(),
            all = parseInt(clean) + parseInt(newprix);

        prix.val(newprix+'.00DA').data('price', newprix);
        tPrice.val(all+'.00DA').data('price', all);
    });

});