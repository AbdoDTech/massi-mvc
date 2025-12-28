$(function () {
	'use strict';

	$('.confirm').click(function() {

		return confirm('Etes-vous sûr que vous voulez supprimer ?')

	});

    $(document).on('keyup', '.quant', function(){
        var quant = $(this).val(),
            price = $(this).parent().siblings().find('.unitie').val(),        
            result = quant * price;
            $(this).parent().siblings().find('.prix').val(result);
    });

    $(document).on('blur', '#choose', function(){
    	var num = parseInt($(this).val());
    	$(".quant[data-id='" + num + "']").attr('id','quant');
    	$(".prix[data-id='" + num + "']").attr('id','prix');

    });

    $(document).on('keyup', '#quant', function(){
        var num = parseInt($('#choose').val());
        var x = 0;
        var x1 = 0;
        for (var i = 1; i <= num; i++) {
           	x += parseInt($(".quant[data-id='" + i + "']").val());
           }
        $('#tot-pic').val(x);

        for (var i = 1; i <= num; i++) {
           	x1 += parseInt($(".prix[data-id='" + i + "']").val());
           }
        $('#tot-prx').val(x1);
        $('#paide').val(x1);

    });

    $('#paide').on('keyup', function(){
        var paid = $(this).val(),
            total = $('#tot-prx').val();
        var result = total - paid;
        $('#rest').val(result);

    });

    $(document).on('change', '.lit', function(){
        var ret = $(this).parent().parent().parent().data('id');
        var old = $(this).attr("name");
        $(this).attr("name",old + ret);
    });

});