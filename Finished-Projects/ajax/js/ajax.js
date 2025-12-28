$(function(){

	'use strict';

	// POST & GET Method

	/*$('#sub').click(function(){

		var user = $("#name").val();

		$.get("action.php", {name:user}, function(data){

			$("#result").html(data);

		});

	});*/

	// Ajax Method

	$('#sub').click(function(){

		var user = $("#name").val();

		$.ajax({
			url: 'action.php',
			data: {name:user},
			type: 'GET',
			success: function(data) {

				$("#result").html(data);

			}

		});

	}); 


});