$(function(){

	'use strict';

    /* Client Get Form Function */
	$('#form-number').on('keyup', function(){

		var number = $(this).val(),
			type = $('#client-coise').val();

		$.ajax({
            url: 'controller/client.c.php',
            type: 'post',
            data: {form_type: type,form_number: number},
            beforeSend:function(){
                $('#form-result').slideDown(1000).html('<div class="text-center"><img src="ajax/ajax-loader.gif"/></div>');
            },success: function(e){
                 $('#form-result').html(e);
            }
        });	

	});

    /* Resource Get Form Function */
    $('#resource-number').on('keyup', function(){

        var number = $(this).val(),
            type = $('#resource-choise').val();

        $.ajax({
            url: 'controller/resource.c.php',
            type: 'post',
            data: {form_type: type,form_number: number},
            beforeSend:function(){
                $('#resource-result').slideDown(1000).html('<div class="text-center"><img src="ajax/ajax-loader.gif"/></div>');
            },success: function(e){
                 $('#resource-result').html(e);
            }
        }); 

    });

    /* client Search For Resources */
    $(document).on('click', '#searchsource', function(){

        var searchtype = $(this).data('type');

        if(searchtype == 1){

            var myInfo = {
                    cate : $('p#cate').data("mass"),
                    type : $('p#type').data("mass"),
                    modl : $('p#model').data("mass"),
                    capa : $('p#capa').data("mass"),
                    seat : $('p#seat').data("mass"),
                    year : $('p#year').data("mass"),
                    pric : $('p#price').data("mass")
                };

            $.ajax({
                url: 'controller/client.c.php',
                type: 'post',
                data: {searchMob: myInfo},
                success: function(e){
                    console.log(e);
                     $('#show-resources').fadeOut(10).html(e).fadeIn(200);
                }
            });        

        }else if(searchtype == 2){

            var myInfo = {
                    cat : $('p#cat').data("mass"),
                    sur : $('p#surf').data("mass"),
                    chm : $('p#chmb').data("mass"),
                    dur : $('p#dure').data("mass"),
                    pri : $('p#prix').data("mass")
                };

            $.ajax({
                url: 'controller/client.c.php',
                type: 'post',
                data: {searchImo: myInfo},
                success: function(e){
                    console.log(e);
                     $('#show-resources').fadeOut(10).html(e).fadeIn(200);
                }
            });

        }

    });

    /* Source Search For Client */
    $(document).on('click', '#searchclient', function(){

        var searchtype = $(this).data('type');

        if(searchtype == 1){

            var myInfo = {
                    cate : $('p#cate').data("mass"),
                    type : $('p#type').data("mass"),
                    modl : $('p#model').data("mass"),
                    capa : $('p#capa').data("mass"),
                    seat : $('p#seat').data("mass"),
                    year : $('p#year').data("mass"),
                    pric : $('p#price').data("mass")
                };

            $.ajax({
                url: 'controller/resource.c.php',
                type: 'post',
                data: {searchMob: myInfo},
                success: function(e){
                    console.log(e);
                     $('#show-resources').fadeOut(10).html(e).fadeIn(200);
                }
            });        

        }else if(searchtype == 2){

            var myInfo = {
                    cat : $('p#cat').data("mass"),
                    sur : $('p#surf').data("mass"),
                    chm : $('p#chmb').data("mass"),
                    dur : $('p#dure').data("mass"),
                    pri : $('p#prix').data("mass")
                };

            $.ajax({
                url: 'controller/resource.c.php',
                type: 'post',
                data: {searchImo: myInfo},
                success: function(e){
                    console.log(e);
                     $('#show-resources').fadeOut(10).html(e).fadeIn(200);
                }
            });

        }

    });

});