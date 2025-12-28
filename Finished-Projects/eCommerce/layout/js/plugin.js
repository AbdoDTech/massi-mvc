$(function () {

	'use strict';

	// Switch Betwin Login Signup

	$('.login-page h1 span').click(function() {

		$(this).addClass('selected').siblings().removeClass('selected');

		$('.login-page form').hide();

		$('.' + $(this).data('class')).fadeIn(100);

	});

	// live preview show 

	$('.live').keyup(function() {

		$($(this).data('class')).text($(this).val());

	});



	// Hide And Show the Latest Panel
	 
	$('.toggel-info').click(function () {

		$(this).toggleClass("fa-minus").parent().next(".panel-body").slideToggle();

	});


	//hide Placeholder On Form Focus

	$('[placeholder]').focus(function () {

		$(this).attr('data-text', $(this).attr('placeholder'));

		$(this).attr('placeholder', '');		

	}).blur(function () {

		$(this).attr('placeholder', $(this).attr('data-text'));

	});


	// Show & Hide Password

	$('');


	// confirm The Delete

	$('.confirm').click(function() {

		return confirm('Are You Sure You Want To Delete ?')

	});


	// Calls the selectBoxIt method on your HTML select box

  	$("select").selectBoxIt({

  		// Uses the jQuery 'fadeIn' effect when opening the drop down
    	showEffect: "fadeIn",

    	// Sets the jQuery 'fadeIn' effect speed to 400 milleseconds
    	showEffectSpeed: 400,

    	// Uses the jQuery 'fadeOut' effect when closing the drop down
    	hideEffect: "fadeOut",

    	// Sets the jQuery 'fadeOut' effect speed to 400 milleseconds
    	hideEffectSpeed: 400,

    	autoWidth: false

  	});

});