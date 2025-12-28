$(function () {	

	'use strict';
	/* show notification */
	var count = $('.my-not').data('count');
	if(count > 0 && count < 10){
		$('.my-not').css('display', 'inline-block');
	}else if(count > 9){
		$('.my-not').css('display', 'inline-block');
		$('.my-not').text('9+');
	}

	// swith between chang info and chang password
	$('.head-icon').click(function(){
		var target = $(this).data('target');
		$(this).addClass('active').siblings().removeClass('active');
		$('#' + target).addClass('active').siblings().removeClass('active');
	});

	// active sidebar ele
	var active = $('#sidebar').data('active');
	$('.sidebar-ele[data-name='+active+']').addClass('active').click(function(){
		$(this).addClass('active').siblings().removeClass('active');
	});

	// Toggel Sidebar
	$('#tgl-btn').click(function() {
		$('#sidebar').toggleClass('collapsed');
		$('#sidebar li .link-text').toggle("slow");
		$('#sidebar-holder').toggleClass('sidebar-none');
		$('#page-wrapper').toggleClass('all-size');
	});

	/* hide drop down whene blur */
	$('#wrapper').click(function(){
		$('ul.drop-down').hide("fast");
		$('.user-box span').removeClass('active');
	});

	/* Start Popup Settings */ 
	$('.close').click(function(e) {
		e.preventDefault()
		$(this).parentsUntil('.pop-up').parent().fadeOut(500);
      	$(this).find('.in-pop').css({'width': '60%', 'left': '20%'});
		$('.pop-up').find('#resault').css('display', 'flex');
		$(this).parent('.scc-msg').slideUp(300);
		$(this).parent('.err-msg').slideUp(300);
	});

    $('.pop-up').click(function() {

      	$(this).fadeOut(500);
      	$(this).find('.in-pop').css({'width': '60%', 'left': '20%'});
      	$(this).find('#resault').css('display', 'flex');
      	$(this).find('.scc-msg').slideUp(300);
		$(this).find('.err-msg').slideUp(300);

    });

    // Slide down more info list
    $('#resault').on('click', '.more', function(){
    	$(this).siblings('ul#detaile').slideToggle();
    });

    // echap key close popup
    $(document).keydown(function(e) {
      	if(e.keyCode == 27) {
        	$('.pop-up').fadeOut(500);
        	$(this).find('.in-pop').css({'width': '60%', 'left': '20%'});
        	$('.pop-up').find('#resault').css('display', 'flex');
      	}
    });

    // ايقااف الا
    $('.in-pop').click(function(e) {
      	e.stopPropagation();
    });

    /*************************** 
    *** get the new add form *** 
    ***************************/
    $('#add').on('click', function(){
        $('.add-form').slideToggle(800);
    });
    
});