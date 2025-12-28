$(function(){

    'use strict';
	/***************************************************************** 
	**************************partners delay**************************
	*****************************************************************/
	$('.deshow').click(function(){
		var ok = confirm('Voulez-vous vraiment arrêter d\'afficher ce partenair ?'),
			id = $(this).data('id');
		if(ok == true){
			$.ajax({
                url: 'Controler/partners.c.php',
                type: 'post',
                data: {deshow: id},
                dataType: 'json',
                success: function(rslt){
                    if(rslt.status == 1){
                    	$('#ptnr-'+rslt.id).fadeOut(300);
                    }else if(rslt.status == 0){
                    	$('.pop-up').fadeIn(300).delay(3000).fadeOut(1000);
                    	$('.pop-in').css({'width': '40%', 'left': '30%'}).delay(4000).css({'width': '60%', 'left': '20%'});
                    	$('#result').html(rslt.msg);
                    }
                }
            });
		}
	});


});