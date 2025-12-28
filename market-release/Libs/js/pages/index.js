$(function () {	

	'use strict';

	/***************************************************************** 
    ********************Show Product Information**********************
    *****************************************************************/

    $('#client-review').submit(function(e){
        e.preventDefault();
        $('.pop-up').fadeIn(300);
        var form_data = $(this).serialize();

        $.ajax({
            url: 'Controler/message.c.php',
            type: 'post',
            data: form_data,
            dataType: 'json',
            beforeSend:function(){
                $('#resault').html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(result){
                if(result.status == 1){
                    $('#resault').addClass('br-rd').css({"background-color": "#024e46"});
                }else{
                    $('#resault').addClass('br-rd').css({"background-color": "#ff6a6a"});
                }
                $('#resault').addClass('review');
                $('#resault').html(result.msg);
                $('.pop-up').delay(3000).fadeOut(300);
            }
        });
    });
});