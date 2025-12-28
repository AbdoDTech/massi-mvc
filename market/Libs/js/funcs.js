'use strict';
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