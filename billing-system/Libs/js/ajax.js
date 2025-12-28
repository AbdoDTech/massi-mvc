$(function(){
	'use strict';

	$(document).on('submit', '.billing-form', function(e){
		e.preventDefault();
		var form_data = $(this).serialize();

        $.ajax({
            type: 'post',
            url: 'Controllers/bills.controller.php',
            data: form_data,
            dataType: 'json',
            success: function(respons){
                if(respons.status == 0){
                	window.open("facture.php?slag="+respons.billid, "_blank", "width=900, height=1000");
                }
            }
        });
	});
});