$(function(){
	'use strict';

    /*************************** 
    ***Call The Register Form*** 
    ***************************/

    $('.butt').on('click', function(){
        var typer = $(this).next('.next').val();

        $.ajax({
            url: 'controller/berau-register.c.php',
            type: 'post',
            data: {type: typer},
            success: function(e){
                $('#resault').html(e);
                $('.pop-up').fadeIn(500);
            }
        });
    });
    
});