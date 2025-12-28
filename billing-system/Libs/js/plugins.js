$(function(){
	'use strict';

	// add new diagnostic row
	$('#new-row').click(function(){
		var counter = $('#rows-counter').val(),
			count = parseInt(counter) + 1;

		$.get('Include/html/diagnostique-row.html', function(data){
            $('.billing-rows').append(data);
            $('#rows-counter').val(count);
            $('.billing-rows').children().last().find('.input[name="diagnostique"]').attr('name', 'diagnostique-'+count);
            $('.billing-rows').children().last().find('.input[name="unite"]').attr('name', 'unite-'+count);
            $('.billing-rows').children().last().find('.input[name="prix"]').attr('name', 'prix-'+count);
        });
	});

	// remove diagnostic row
	$(document).on('click', '.remove-row', function(){
		var counter = $('#rows-counter').val(),
			count = counter - 1;
		$(this).parent('.diag-row').slideUp(300, function(){
			$(this).remove();
			$('#rows-counter').val(count);
		});
	});

	$(document).on('change', '.trigger', function(){
		var unitPrice = $(this).val(),
			unites = $(this).parent().siblings('.quant').find('.input').val(),
			price = unitPrice * unites,
			oldTotal = $('#prix-total').val(),
			newTotal = parseInt(oldTotal) + parseInt(price);

		$('#prix-total').val(newTotal);
	});

});