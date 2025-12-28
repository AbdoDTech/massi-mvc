$(function(){
	'use strict';
	/* filter tabel by cate */
	$(document).on('click', '.msg-fltr', function(){
		$(this).addClass('active');
		$(this).siblings().removeClass('active');
		var qry = $(this).data('query');

		$.ajax({
            url: 'Controler/messages.c.php',
            type: 'post',
            data: {query: qry},
            success: function(r){
            	$('.messagrie-body').html(r);
                  $('#hidden-query').val(qry);
            }
        });
	});

	/* edit message status and following */
	$(document).on('click', '.actioni', function(){
		var ele = $(this),
			id = ele.data('id'),
			action = ele.data('action'),
			typer = ele.data('type');

		$.ajax({
            url: 'Controler/messages.c.php',
            type: 'post',
            data: {msg: id, action: action},
            dataType: 'json',
            success: function(result){
            	if(result.status == 1){
            		if(result.action == 'follow'){
            			ele.addClass('unfollow').data('action', 'unfollow');
            		}else if(result.action == 'unfollow'){
            			ele.removeClass('unfollow').data('action', 'follow');
            		}else if(result.action == 'aprove'){
            			ele.parent().parent('.msg').addClass('done');
            			if(typer == 'review'){
            				ele.removeClass('actioni fa-comment').addClass('fa-comment-o');
            			}else{
            				ele.removeClass('actioni fa-envelope').addClass('fa-envelope-open');
            			}
            		}
            	}
            }
        });
	});

	/* edit message status and following */
	$('#resault').on('click', '.aprover', function(){
		var ele = $(this),
			id = ele.data('id'),
			action = ele.data('action'),
			src = $('.msg-action i[data-id='+id+'][data-action='+action+']');
		$.ajax({
            url: 'Controler/messages.c.php',
            type: 'post',
            data: {msg: id, action: action},
            dataType: 'json',
            success: function(result){
            	if(result.status == 1){
            		if(result.action == 'follow'){
            			ele.addClass('unfollow').data('action', 'unfollow');
            			src.addClass('unfollow').data('action', 'unfollow');
            		}else if(result.action == 'unfollow'){
            			ele.removeClass('unfollow').data('action', 'follow');
            			src.removeClass('unfollow').data('action', 'follow');
            		}else if(result.action == 'aprove'){
            			ele.removeClass('aprover fa-comment').addClass('fa-comment-o');
            			src.removeClass('actioni fa-comment').addClass('fa-comment-o');
            			src.parent().parent('.msg').addClass('done');
            		}
            	}
            }
        });
	});

	/* show new message form */
	$('#new-message').click(function(){
		var forum = 'new-message';
		$.ajax({
		url: 'Controler/messages.c.php',
            type: 'post',
            data: {forum: forum},
            success: function(form){
            	$('#resault').html(form);
            	$('.pop-up').delay(500).fadeIn(300);
            }
		});
	});

	/* send a new message */
	$('#resault').on('submit', '#send-msg', function(e){
		e.preventDefault();
		var form_data = $(this).serialize(),
		    resp = $('#form-result');

		$.ajax({
		url: 'Controler/messages.c.php',
            type: 'post',
            data: form_data,
            dataType: 'json',
            success: function(rslt){
            	
            }
		});
	});
});