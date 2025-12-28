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
                resp.removeClass('scc-msg');
                resp.removeClass('err-msg');
                resp.delay(100).html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(result){
                resp.find('.preloader').fadeOut(300);
                if(result.status == 1){
                    resp.addClass('scc-msg');
                }else if(result.status == 0){
                    resp.addClass('err-msg');
                }
                if("print" in result){
                    window.open("inc/invoices/online-sell.ivc.php", "_blank", "width=400, height=1000");
                }
                resp.delay(400).html(result.msg);
            }
        });
    });

    /*****************************************************************
    ******************** filter statistic by date ********************
    *****************************************************************/
    $('#sort').change(function(){
        var trg = $('#sort option:selected').val();

        $.ajax({
            url: 'Controler/orders.c.php',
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
});