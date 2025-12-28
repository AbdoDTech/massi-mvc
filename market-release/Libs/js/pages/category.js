$(function () {
    'use strict';
    /***************************************************************** 
    *************************Bring cat products***********************
    *****************************************************************/
    $('.sous-cat').click(function(){
        var id = $(this).data('id');
        var ele = $(this);
        $.ajax({
            url: 'Controler/category.c.php',
            type: 'post',
            data: {getProd: id},
            beforeSend:function(){
                $('.all-products').children().fadeOut(600);
                $('.all-products').delay(700).html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(r){
                ele.addClass('active').siblings().removeClass('active');
                $('.preloader').fadeOut(300);
                $('.all-products').delay(300).html(r);
                addClassActive();
            }
        });
    });

    /***************************************************************** 
    *********************pagginat table global************************
    *****************************************************************/

    $(document).on('click', '.dst-page', function(){
        if($(this).hasClass('dst-prev')){
            if($('.current').data('page') <= 1){
                var page = 1;
            }else{
                var page = $('.current').data('page') - 1;
            }
        }else if($(this).hasClass('dst-next')){
            if($('.current').data('page') >= $(this).data('max')){
                var page = $('.current').data('page');
            }else{
                var page = parseInt($('.current').data('page')) + 1;
            }
        }else{
            var page = $(this).data('page');
        }
        var query = $('#hidden-query'),
            title = query.val(),
            order = query.data('order'),
            table = query.data('table'),
            prnt = $('.all-products');
        
        $.ajax({
            url: 'Controler/'+table+'.c.php',
            type: 'post',
            data: {pagginat: page, title: title, order: order},
            beforeSend:function(){
                prnt.html('<div class="preloader"><img src="Libs/images/preloader.gif"/></div>');
            },
            success: function(e){
                $('.preloader').fadeOut(200);
                prnt.delay(500).html(e);
                $('.dst-page[data-page='+page+']').addClass('current').siblings('.dst-page').removeClass('current');
                addClassActive();
            }
        });  
    });
});