$(function(){
	'use strict';	

    /*****************************************************************
    ******************** filter statistic by date ********************
    *****************************************************************/
    $('#sort').change(function(){
        var trg = $('#sort option:selected').val();

        $.ajax({
            url: 'Controler/sells.c.php',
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