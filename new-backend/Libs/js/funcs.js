function addClassActive(){
    var id = 'all';
    $.ajax({
        url: 'Controler/product.c.php',
        type: 'post',
        data: {selected: id},
        dataType: 'json',
        success: function(result){
            if(result.cart.status == 1){
                var newCount = result.cart.number > 9 ? '9+' : result.cart.number;
                $('#ord-noti').text(newCount);
                result.cart.prods.forEach(function(item, index){
                    $('.his-id[data-id="'+item+'"]').siblings('.buy-product').addClass('active');
                });
            }
            if(result.save.status == 1){
                result.save.prods.forEach(function(item, index){
                    $('.his-id[data-id="'+item+'"]').siblings('.love-product').addClass('active');
                });
            }
        }
    });
}

/******************************************** cart functions *****************************************/
function increamCartIcon(){
    var countPlace = $('#ord-noti'),
        cartCount = countPlace.text();

    if(cartCount != '9+' && cartCount != 9){
        countPlace.text(parseInt(cartCount) + 1);
    }else if(cartCount == 9){
        countPlace.text('9+');
    }
}

function dicreamCartIcon(number){
    var countPlace = $('#ord-noti');

    if(number > 9){
        countPlace.text('9+');
    }else {
        countPlace.text(number);
    }
}

function productAddedToCart(id, msg, action){
    /* set variables */
    var mybtn = $('.his-id[data-id="'+id+'"]'),
        result = $('#resault').find('.select-qnt');

    if(action == 'scc'){
        /* make order button shin */
        mybtn.siblings('.buy-product').addClass('active');

        /* show result */
        result.html(msg).addClass('scc');
        setTimeout(function(){
            $('.pop-up').fadeOut(500);
        }, 1000);
    }else if(action == 'err'){
        result.html(msg).addClass('err');
        setTimeout(function(){
            $('.pop-up').fadeOut(500);
        }, 1000);
    }
}

function productRemovedFromCart(id, msg, action){
    /* set variables */
    var mybtn = $('.his-id[data-id="'+id+'"]'),
        result = $('#resault').find('.delete-prod');

    if(action == 'scc'){
        /* make order button shin */
        mybtn.siblings('.buy-product').removeClass('active');

        /* show result */
        result.html(msg).addClass('scc');
        setTimeout(function(){
            $('.pop-up').fadeOut(500);
        }, 2000);
    }else if(action == 'err'){
        /* show result */
        result.html(msg).addClass('err');
        setTimeout(function(){
            $('.pop-up').fadeOut(500);
        }, 2000);
    }
}

/******************************************** payments functions *****************************************/
function addHorizontalProduct(info, id){
    $.get("inc/panels/hor-product.panel.php", function (data) {
        $("#check-order").prepend(data);

        // getting product info
        var prod = $("#check-order .side-prod:first-child"),
            imag = $('.product[data-id="'+id+'"] .product-img img').attr('src'),
            name = $('.product[data-id="'+id+'"] .product-info .info-head strong').text(),
            desc = $('.product[data-id="'+id+'"] .product-info .info-head').text(),
            horId   = info.detail_prod,
            price = info.total_price,
            qnt   = info.detail_quanti;

        prod.attr('data-id', horId);
        prod.find('.res-img').attr('src', imag);
        prod.find('.side-prod--title strong').text(name);
        prod.find('.side-prod--desc #name').text(desc);
        prod.find('.side-prod--quanti #qnt').text(qnt);
        prod.find('.side-prod--price #price').text(price);

    });
}

function changeOrderPrice(newPrice){
    var oldPrice = $('#prod-price').data('prc'),
        price = parseInt(oldPrice) + parseInt(newPrice),
        total = parseInt(price) + parseInt($('#del-price').data('prc'));

    $('#prod-price').text(price+' DA');
    $('#prod-price').data('prc', price);
    $('#tot-price').text(total+' DA');
    $('#tot-price').data('prc', total);
}

function removeHorProduct(id) {
    $('.side-prod[data-id="'+id+'"]').remove();
}

function loadCartModification(arr){
    var total = parseInt(arr.prices['temp_price']) + parseInt($('#del-price').data('prc'));
                
    $('.pop-up').fadeOut(300);
    $('#check-order').html(arr.content);

    $('#prod-price').text(arr.prices['temp_price']+' DA');
    $('#prod-price').data('prc', arr.prices['temp_price']);
    $('#tot-price').text(total+' DA');
    $('#tot-price').data('prc', total);
}

/******************************************** filtring functions *****************************************/
function addFilterToBar(type, action, value){
    $('.filters').children('.dc-filter[data-type='+type+']').remove();
    $('.filters').append('<span class="br-rd dc-filter" data-type="'+type+'" data-val="'+action+'"> '+value+' <i class="fa fa-close"></i></span>');
}

function removeFilterFromBar(action){
    $('.filters .dc-filter[data-val='+action+']').remove();
}

function selctFilters(){
    var query = {};

    $('.filters').children('.dc-filter').each(function(i, e){
        var filter = {};
        filter['type'] = $(this).data('type');
        filter['value'] = $(this).data('val');
        query[i] = filter;
    });
    return query;
}

function sendFiltringRequest(query){
    var jsonString = JSON.stringify(query),
        container = $('#products-box');

    $.ajax({
        url: 'Controler/filter.c.php',
        type: 'post',
        async: false,
        data: {conditions: jsonString},
        beforeSend:function(){
            container.html('');
        },
        success: function(result){
            container.prepend(result);
        }
    });
}