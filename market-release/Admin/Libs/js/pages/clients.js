$(function(){
	
	'use strict';

    /***************************************************************** 
    ******************** see client orders ***************************
    *****************************************************************/
    $('#resault').on('click', '#his-orders', function(){
        var id = $(this).data('id');

        $.ajax({
            url: 'Controler/clients.c.php',
            type: 'post',
            data: {client: id},
            success: function(r){
                $('#show-his-orders').html(r);
                $('#show-his-orders #orders').slideDown(300);
            }
        });
    });

    /*****************************************************************
    ******************** filter statistic by date ********************
    *****************************************************************/
    $('#sort').change(function(){
        var trg = $('#sort option:selected').val();

        $.ajax({
            url: 'Controler/clients.c.php',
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