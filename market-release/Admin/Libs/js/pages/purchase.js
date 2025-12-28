$(function(){

	'use strict';
	/*****************************************************************
    ******************** filter statistic by date ********************
    *****************************************************************/
    $('#sort-date').change(function(){
        var trg = $('#sort-date option:selected').val();
        $.ajax({
            url: 'Controler/purchase.c.php',
            type: 'post',
            data: {dateFilter: trg},
            beforeSend:function(){
               	$('.stq-panels').html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(rslt){
                $('.preloader').fadeOut(200);
                $('.stq-panels').delay(600).html(rslt);
            }
        });
    });

    $('#add-form').on('blur', '#prod-num', function(){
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

    $('#resault').on('click', '.purchase-dtl', function(){
        var id = $(this).data('id'),
            rspns = $('#show-purchase-detail-panel');
        if(rspns.hasClass('open')){
            $('#purchase-detail-result').slideUp(300);
            rspns.removeClass('open');
        }else{
            $.ajax({
                url: 'Controler/purchase.c.php',
                type: 'post',
                data: {purchaseDetail: id},
                beforeSend:function(){
                    rspns.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
                },
                success: function(rslt){
                    rspns.addClass('open');
                    rspns.find('.preloader').fadeOut(200);
                    rspns.delay(500).html(rslt);
                }
            });
        }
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
});