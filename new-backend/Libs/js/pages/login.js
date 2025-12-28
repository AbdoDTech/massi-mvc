$(function () { 

    'use strict';

    /***************************************************************** 
    ****************Make Visitor Logged Or Register*******************
    *****************************************************************/
    $(document).on('submit', '.authen', function(e){
        e.preventDefault();

        var form_data = $(this).serialize();
        var respond = $(this).find('.respons');
        respond.fadeIn(300).html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
        $.ajax({
            type: 'post',
            url: 'Controler/authentication.c.php',
            data: form_data,
            dataType: 'json',
            beforeSend:function(){
                if(respond.hasClass('err')){
                    respond.empty();
                    respond.removeClass('err', function(){
                        
                    });
                }else {
                    respond.fadeIn(300).html('<div class="preloader"><img class="res-img" src="Libs/images/preloader.gif"/></div>');
                }   
            },
            success: function(respons){
                respond.fadeIn(300).html(respons.msg);
                if(respons.status == 0){
                    respond.addClass('scc');
                    setTimeout(function(){
                        window.location.href = "profil.php";
                    }, 2000);
                }else {
                    respond.addClass('err');
                }
            }
        });
    });
});