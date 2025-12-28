$(function(){
	
	'use strict';

    /***************************************************************** 
    ********************** update admin role *************************
    *****************************************************************/

    $(document).on('change', '.admin-role', function(){
        var admin = $(this).data('id'),
            role = $(this).children('option:selected').val(),
            parent = $(this).parent('.role');
        $(this).fadeOut(300);

        $.ajax({
            url: 'Controler/admins.c.php',
            type: 'post',
            data: {admin: admin, role: role},
            dataType: 'json',
            beforeSend:function(){
                parent.delay(400).html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(e){
                parent.children('.preloader').fadeOut(300);
                if(e.status != 1){
                    parent.css('background-color', '#ffa0a0d6');
                    parent.delay(400).html(e.msg);
                }else if(e.status == 1){
                    parent.css('background-color', '#a6e2aad6');
                    parent.delay(400).html(e.msg);
                }
            }
        });
    });
});