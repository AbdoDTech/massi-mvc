$(function(){
	'use strict';

	//adjust header height

  $('.shadow').height($(window).height());

  $('.hero-slides').each(function() {

		$(this).css('paddingTop', ($(window).height() - $('.single-hero-slide').height()) / 2);

   });

  $(window).resize(function () {

 		$('.shadow').height($(window).height());

 		$('.hero-slides').each(function() {

 			$(this).css('paddingTop', ($(window).height() - $('.single-hero-slide').height()) / 2);

 		});

  });

   // thumbnaills galery 

    var numImg = $('.thumbnaills').children().length,

          marg = '.5';

    var totalMarg = marg * (numImg - 1);

    var imgWidth = (100 - totalMarg) / numImg;

    $('.thumbnaills img').css({

      'width' : imgWidth + '%',
      'margin-right' : marg + '%'

    });

    $('.thumbnaills img').click(function() {

      $(this).addClass('selected').siblings().removeClass('selected');

      $('.master-img img').fadeOut().attr('src', $(this).attr('src')).fadeIn(200); 

    });

    $('.master-img i').click(function() {

      // next slide

      if($(this).hasClass('fa-chevron-right')){

        if($('.thumbnaills .selected').is(':last-child')) {

          $('.thumbnaills img').eq(0).click();

        } else{

          $('.thumbnaills .selected').next().click();
        
        }

      }

      // prev slide

      if($(this).hasClass('fa-chevron-left')){

        if($('.thumbnaills .selected').is(':first-child')) {

          $('.thumbnaills img').eq(4).click();

        } else{

          $('.thumbnaills .selected').prev().click();
        
        }

      }

    });

    //Our Auto slide

  (function autoSlider() {

    $('.slide .front').each(function () {

        if (!$(this).is(':last-child')) {

            $(this).delay(3000).fadeOut(1000, function () {

               $(this).removeClass('front').next().addClass('front').fadeIn();

               autoSlider();

            });

        } else {

            $(this).delay(3000).fadeOut(1000, function () {

               $(this).removeClass('front');

               $('.slide div').eq(0).addClass('front').fadeIn();

               autoSlider();

            });

        }

    	});
	}());

	/* End Of Auto Slide */ 

  /* Start Popup Settings */ 

  $('.close').click(function(e) {

    e.preventDefault();

    $(this).parentsUntil('.pop-up').parent().fadeOut(500);

  });

  $('.pop-up').click(function() {

    $(this).fadeOut(500);

  });

  // ايقااف الا

  $('.in-pop').click(function(e) {

    e.stopPropagation();

  });

  // echap key close popup

  $(document).keydown(function(e) {

    if(e.keyCode == 27) {

      $('.pop-up').fadeOut(500);

    }

  });

   // links add active class

   $('.maine-nav ul li a').click(function() {

    $(this).addClass('active').parent().siblings().find('a').removeClass('active');

   });

   //smooth scroll

   $('.maine-nav ul li a').click(function(e){

      e.preventDefault();

      $('html, body').animate({

         scrollTop: $('#' + $(this).parent().data('value')).offset().top

      }, 1000);

   });

   // Sync Navbar ScrollTop

   $(window).scroll(function() {

    $('.block').each(function() {

      if($(window).scrollTop() >= $(this).offset().top) {

        var blockId = $(this).attr('id');

        $('.maine-nav .nav-item-kid.active').removeClass('active');

        $('.maine-nav .nav-item-kid[data-value="' + blockId + '"]').addClass('active');

      }

    });

  });  

});