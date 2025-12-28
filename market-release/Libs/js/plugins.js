$(function () {	

	'use strict';
	
	//drop user panel
	$('.drop-link .fa').click(function(){
	    $(this).parent('.drop-link').siblings('.drop-link').removeClass("active").find('.drop-down').slideUp(200);
	    $(this).parent('.drop-link').toggleClass("active").find('.drop-down').delay(200).slideToggle(500);
	});
	
	$(document).on("click", function(event){
	    var trigger = $(".drop-link");
	    if(trigger !== event.target && !trigger.has(event.target).length){
	        $(".drop-down").slideUp(300);
	    	$('.drop-link').removeClass("active");
	    }            
	});

	$('.ordring').click(function(e) {
      	e.stopPropagation();
    });

	//drop cats in
	$('.small-size').click(function(){
		$('.hidden-cats').removeClass('show-my-sous-cat');
		$(this).next('ul').toggleClass('show-my-cat');
	});

	//drop cats in
	$('.show-me-cats').click(function(){
		$('.small-size').next('ul').removeClass('show-my-cat');
		$('.hidden-cats').toggleClass('show-my-sous-cat');
	});

	// pages-loader control
	// Control Page Preloader
	$(window).on('load', function(){
	    $('#animating').fadeOut(); 
	    $('#page-loader').delay(550).fadeOut('slow');
	});

	// drop down nav bar
	$('#drop-cat').click(function(){
		$('ul.drop-cats').toggleClass('active');
	});

	// Switch Betwin Login Signup
	var gool = $('.registration-page .page-header .selected').data('class');
	$('.'+gool).show();
	$('.registration-page .page-header span').click(function() {
		$(this).addClass('selected').siblings().removeClass('selected');
		$('.' + $(this).siblings().data('class')).hide();
		$('.' + $(this).data('class')).fadeIn(800);
	});

	// change the total and delevry price automatic
	$('#delivry').change(function(){
		var prod = parseInt($('#prod-price').data('prc')),
			newDlv = $('#delivry option:selected').val() == 'Standard' ? 200 : 300,
			newPrice = prod + newDlv;
		$('#del-price').text(newDlv+'DA');
		$('#del-price').data('prc', newDlv);
		$('.global-Info #tot-price').text(newPrice+'DA');
		$('.global-Info #tot-price').data('prc', newPrice);
	});

	// swith between chang info and chang password
	$('#profil-content').on('click', '.head-icon', function(){
		var target = $(this).data('target');
		$(this).addClass('active').siblings().removeClass('active');
		$('#' + target).addClass('active').siblings().removeClass('active');
	});

	// add class active to the first sidebar element
	var activCat = $('#active-ele').val();
	$('#fixed-side').find('#sous-'+activCat).addClass('active');

	// fixed navbar
	$(window).scroll(function() {
		var navBar = $('#uper-bar'),
			sidebar = $('#fixed-side'),
	    	ScrTop =  $('#scroll-top');
  		$(this).scrollTop() >= 200 ? navBar.addClass('fixed-uperbar') : navBar.removeClass('fixed-uperbar');
  		$(this).scrollTop() >= 54 ? sidebar.addClass('fixed-bar') : sidebar.removeClass('fixed-bar');
  		// Scrool To Top Button
	    if($(this).scrollTop() >= 1000) {
	      	if(ScrTop.is(':hidden')) {
	        	ScrTop.fadeIn(500);
	      	}
	    }else {
	      	if(ScrTop.is(':visible')) {
	        	ScrTop.fadeOut(500);
	      	}
	    }
	});

	$('#scroll-top').click(function() {
      $('html, body').animate({
         scrollTop: 0
      }, 1200);
    });

	// Control Drop-Down
	$('.user-box span').click(function() {
		$(this).toggleClass("active").siblings().removeClass('active');
		$(this).next('ul.drop-down').toggle("fast");
		$(this).siblings().next('ul.drop-down').hide("fast");
	});

	/* Start Popup Settings */ 
	$('.close').click(function(e) {
		e.preventDefault();
		$(this).parentsUntil('.pop-up').parent().fadeOut(500);
		$('.pop-up').find('#resault').css('display', 'flex');
		$(this).parent('.scc-msg').slideUp(300);
		$(this).parent('.err-msg').slideUp(300);
		if($('.pop-up').hasClass('edit-cart')){ $('.pop-up').removeClass('edit-cart')}
	});

    $('.pop-up').click(function() {
      	$(this).fadeOut(500);
      	$(this).find('#resault').css('display', 'flex');
      	$(this).find('.scc-msg').slideUp(300);
		$(this).find('.err-msg').slideUp(300);
		if($('.pop-up').hasClass('edit-cart')){ $('.pop-up').removeClass('edit-cart')}
    });

    // echap key close popup

    $(document).keydown(function(e) {
      	if(e.keyCode == 27) {
        	$('.pop-up').fadeOut(500);
        	$('.pop-up').find('#resault').css('display', 'flex');
			if($('.pop-up').hasClass('edit-cart')){ $('.pop-up').removeClass('edit-cart')}
      	}
    });

    // ايقااف الا

    $('.in-pop').click(function(e) {
      	e.stopPropagation();
    });

	$('#resault').on('click', '.close', function(){
		$(this).parent('.scc-msg').slideUp(300);
		$(this).parent('.err-msg').slideUp(300);
    });

});	