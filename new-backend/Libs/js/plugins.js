$(function () {	

	
	'use strict';
	
	//small screen functions
	if (window.matchMedia('(max-width: 991px)').matches){		
	
		//slide dropdown from side
		$('.bt-btn').click(function(){
			var target = $(this).data('target');
			if($('.c-info-box .'+target+' .drop-list').hasClass('hidden')){
				//coloring icon
				$(this).addClass('active').siblings().removeClass('active');
				//slideout other srop down if open and add class hidden
				$('.c-info-box .drop-down').not(target).find('.drop-list').animate({width: '0'}, 300).addClass('hidden');
				//slidein the drop down and remove class hidden
				$('.'+target+' .drop-list').animate({width: '100vw'}).removeClass('hidden');
			}else {
				$(this).removeClass('active');
				$('.'+target+' .drop-list').animate({width: '0'}).addClass('hidden');
			}
		});

		//drop search form in small media
		$('#searcher').click(function(){
			if($('#uper-bar').hasClass('fixed-uperbar')){
				$('.search-box').css('top', '7.9rem').slideToggle(300).css('display', 'flex').toggleClass('sm-srch-vsbl');
			}else {
				$('.search-box').css('top', '9.1rem').slideToggle(300).css('display', 'flex').toggleClass('sm-srch-vsbl');
			}
		});

		//slidetoggle category filter bar
		$('.show-filter-bar').click(function (){
			$('.filter-bar').slideToggle(600);
		});

	}else if(window.matchMedia('(min-width: 992px)').matches){
	//larg screen functions
		//drop user panel
		$('.glob').click(function(){
		    $(this).find('.drop-list').slideToggle(300);
		    $(this).find('.drop-link').toggleClass("active");
		    $(this).siblings('.glob').find('.drop-link').removeClass("active");
		    $(this).siblings('.glob').find('.drop-list').slideUp(200);
		});

		
	}
	
	$(document).on("click", function(event){
	    var trigger = $(".glob");
	    if(trigger !== event.target && !trigger.has(event.target).length){
	        $(".drop-list").slideUp(300);
	    	$('.glob').find('.drop-link').removeClass("active");
	    }            
	});

	/* change authentication form (login/signup) */
	$(document).on('click', '.other-action .btn', function(e){
		e.preventDefault();
		var target = $(this).data("target");
		$(this).parent('.other-action').parent(".info-form").slideUp(300, function(){
			$('.'+target).slideDown(300).find('>:first-child inpt').focus();
		});
		
	});

	/* hide and show note */
	$('.note .note-head .fa.hide').click(function(){
		var status = $(this).parent('.note-head').next('.dynamic-part').data('status');
		if(status === 'visible'){
			$(this).removeClass('fa-chevron-up').addClass('fa-chevron-down');
			$('.dynamic-part').slideUp(300).data('status', 'hidden');
		}else if (status === 'hidden'){
			$(this).removeClass('fa-chevron-down').addClass('fa-chevron-up');
			$('.dynamic-part').slideDown(300).data('status', 'visible');
		}
	});

	// fixed navbar
	$(window).scroll(function() {
		var navBar = $('#uper-bar'),
			sidebar = $('#fixed-side'),
	    	ScrTop =  $('#scroll-top');

	    //hide searchbar
	    if(window.matchMedia('(max-width: 991px)').matches && $('.search-box').hasClass('sm-srch-vsbl')){
	     	$('.search-box').removeClass('sm-srch-vsbl').slideUp(300);
	    }

	    // show uperbar when scroll is more then 250px
  		$(this).scrollTop() >= 400 ? navBar.addClass('fixed-uperbar') : navBar.removeClass('fixed-uperbar');
  		$(this).scrollTop() >= 300 && $(this).scrollTop() <= 700 ? navBar.find('.drop-link.active').removeClass("active").siblings('.drop-list').slideUp(0) : '';
  		$(this).scrollTop() >= 800 ? navBar.css('top', '0') : navBar.css('top', '-12rem');

  		// fix sidebar whene scroll down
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

	// change the total and delevry price automatic
	$('#delivry').change(function(){
		var prod = parseInt($('#prod-price').data('prc')),
			newDlv = $('#delivry option:selected').val() == 'Standard' ? 200 : 300,
			newPrice = prod + newDlv;
		$('#del-price').text(newDlv+' DA');
		$('#del-price').data('prc', newDlv);
		$('.global-Info #tot-price').text(newPrice+' DA');
		$('.global-Info #tot-price').data('prc', newPrice);
	});

	// swith between chang info and chang password
	$('#profil-content').on('click', '.head-icon', function(){
		var target = $(this).data('target');
		$(this).addClass('active').siblings().removeClass('active');
		$('#' + target).addClass('active').siblings().removeClass('active');
	});

	// Control Drop-Down
	$('.user-box span').click(function() {
		$(this).toggleClass("active").siblings().removeClass('active');
		$(this).next('ul.drop-down').toggle("fast");
		$(this).siblings().next('ul.drop-down').hide("fast");
	});

	// slide down answer for question
	$('.qst').click(function() {
		$(this).next('.asr').slidetoggle(300);
	});

/********************************************* Start Popup Settings *******************************************/ 
	$('.pop-up .close').click(function(e) {
		e.preventDefault();
		$(this).parentsUntil('.pop-up').parent().fadeOut(500);
		$('.pop-up .pop-panel').removeClass('show-pop qnt-pop remove-pop');
		if($('.pop-up').hasClass('edit-cart')){ $('.pop-up').removeClass('edit-cart')}
	});

    $('.pop-up').click(function() {
      	$(this).fadeOut(500);
		$('.pop-up .pop-panel').removeClass('show-pop qnt-pop remove-pop');
		if($('.pop-up').hasClass('edit-cart')){ $('.pop-up').removeClass('edit-cart')}
    });

    $('#resault').on('click', '.close-pop', function(){
        $('.pop-up').fadeOut(500);
		$('.pop-up .pop-panel').removeClass('show-pop qnt-pop remove-pop');
		if($('.pop-up').hasClass('edit-cart')){ $('.pop-up').removeClass('edit-cart')}
    });

    $('#resault').on('click', '.change-qnt-val', function(){
        var inpt = $(this).siblings('.val-inpt'),
            value = inpt.val();

        if($(this).hasClass('fa-minus') && value > 1){
            inpt.val((value - 1));
        }else if($(this).hasClass('fa-plus')){
            inpt.val((parseInt(value) + 1));
        }
    });

    $('.change-qnt-val').click(function(){
        var inpt = $(this).siblings('.val-inpt'),
            value = inpt.val();

        if($(this).hasClass('fa-minus') && value > 1){
            inpt.val((value - 1));
        }else if($(this).hasClass('fa-plus')){
            inpt.val((parseInt(value) + 1));
        }
    });

    // echap key close popup

    $(document).keydown(function(e) {
      	if(e.keyCode == 27) {
        	$('.pop-up').fadeOut(500);
			$('.pop-up .pop-panel').removeClass('show-pop qnt-pop remove-pop');
			if($('.pop-up').hasClass('edit-cart')){ $('.pop-up').removeClass('edit-cart')}
      	}
    });

    // ايقااف الا

    $('.pop-panel').click(function(e) {
      	e.stopPropagation();
    });
    $('.drop-list').click(function(e) {
      	e.stopPropagation();
    });

	$('#resault').on('click', '.close', function(){
		$(this).parent('.scc-msg').slideUp(300);
		$(this).parent('.err-msg').slideUp(300);
    });

    /********************************************** payment **************************************************/
    if($('.payment').length > 0) {
    	$('.order.drop-down').hide();
    }

});	