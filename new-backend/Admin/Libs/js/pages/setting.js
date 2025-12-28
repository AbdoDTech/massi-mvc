$(function(){
	'use strict';

	/***************************************************************** 
    ********************Change Personel info**************************
    *****************************************************************/

    $('.edit-my-info').submit(function(e){
    	e.preventDefault();
    	var form_data = $(this).serialize(),
    		area = $(this).find('#result');

    	$.ajax({
            url: 'Controler/setting.c.php',
            type: 'post',
            data: form_data,
        	dataType: 'json',
            beforeSend:function(){
                area.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(result){
                if(result.status == 1){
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
    ********************Change Personel info**************************
    *****************************************************************/

    $('#lay-out').submit(function(e){
        e.preventDefault();
        var form_data = new FormData(this),
            area = $(this).find('#result');

        $.ajax({
            url: 'Controler/setting.c.php',
            type: 'post',
            data: form_data,
            contentType: false,
            cache: false,
            processData:false,
            dataType: 'json',
            beforeSend:function(){
                area.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(result){
                if(result.status == 1){
                    area.css({"background-color": "#5CB138", "color": "#FFF"});
                }else{
                    area.css({"background-color": "#ff6a6a", "color": "#FFF"});
                }
                area.find('preloader').fadeOut(300);
                area.delay(300).html(result.msg).fadeIn(300);
            }
        });
    });
});