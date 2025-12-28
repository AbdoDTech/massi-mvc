$(function(){

    'use strict';
/***************************************************************** 
**************************delivry guy*****************************
*****************************************************************/
    $('#slc-ord').submit(function(e){
        e.preventDefault();
        var form_data = $(this).serialize();
        $.ajax({
            type: 'post',
            url: 'Controler/delivry.c.php',
            data: form_data,
            success: function(r){
                $('#ord-send').append(r);
            }
        });
    });

    $('#resault').on('submit', '#cnf-ord', function(e){
        e.preventDefault();
        var form_data = $(this).serialize();
        var bit = $(this).find('#remove-com').val();
        $.ajax({
            type: 'post',
            url: 'Controler/delivry.c.php',
            data: form_data,
            success: function(r){
                $('#resault').html(r);
                $('#rem-'+bit).slideUp(300);
            }
        });
    });

    $('.selectioned').on('click', '.show-map', function(){
        var id = $(this).data('ording'),
            e = '<div class="delivry-information"><div class="maps"></div><div class="delivry client-confirmation"><form id="cnf-ord" class="delivry-form"><div class="input-area dlv-agt-inp"><label>Code De Command</label><input type="number" name="cmd-code" class="dark-shad" autofocus="autofocus"></div><input type="hidden" name="ord-id" value="'+ id +'" id="remove-com"><input type="submit" name="submit" value="livrer" class="btn btn--blue btn--block dlv-agt-btn"></form></div></div>';

        $('#resault').css("display", "block");
        $('.pop-up').fadeIn(300);
        $('#resault').html(e);
    });
});