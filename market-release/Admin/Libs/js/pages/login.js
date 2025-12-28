$(function () { 
    'use strict';

    /***************************************************************** 
    ****************Make Visitor Logged Or Register*******************
    *****************************************************************/
    $('.auth').submit(function(e){
        e.preventDefault();
        var form_data = $(this).serialize();
        var respond = $(this).find('.respons');

        $.ajax({
            type: 'post',
            url: 'Controler/authentication.c.php',
            data: form_data,
            dataType: 'json',
            beforeSend:function(){
                if(respond.hasClass('err-msg')){
                    respond.empty();
                    respond.removeClass('err-msg', function(){
                        respond.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
                    });
                }else {
                    respond.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
                }   
            },
            success: function(respons){
                respond.fadeIn(300).html(respons.msg);
                if(respons.status > 0){
                    respond.addClass('scc-msg');
                    setTimeout(function(){
                        window.location.href = "index.php";
                    }, 2000);
                }else {
                    respond.addClass('err-msg');
                }
            }
        });
    });
});