$(function(){

    $('#choose').on('keyup', function(){
        var data = $(this).val();
        $.ajax({
            url: 'controler/command.c.php',
            type: 'post',
            data: {choos: data},
            beforeSend:function(){
                $('#result').html('<div class="text-center"><img src="libs/image/ajax-loader.gif"/></div>');
            },success: function(e){
                 $('#result').html(e);
            }
        });

        
    });

    $('#mrq').on('change', function(){
        var data = $(this).val();
        $.ajax({
            url: 'controler/decharge.c.php',
            type: 'post',
            data: {marqa: data},
            beforeSend:function(){
                $('#f_result').html('<div class="text-center"><img src="libs/image/ajax-loader.gif"/></div>');
            },success: function(e){
                 $('#f_result').html(e);
            }
        });

        
    });

    $(document).on('keyup', '#n_model', function(){
        var data = $(this).val(),
            id = $(this).data('id'),
            ink = $("#s_result"+id);
        $.ajax({
            url: 'controler/decharge.c.php',
            type: 'post',
            data: {nmarqa: data},
            beforeSend:function(){
                $(ink).html('<div class="text-center"><img src="libs/image/ajax-loader.gif"/></div>');
            },success: function(e){
                 $(ink).html(e);
            }
        });

        
    });

    $(document).on('change', '.model', function(){
        var da = $(this).val(),
            $this = $(this),
            id = $(this).data('id');
        $.ajax({
            url: 'controler/command.c.php',
            type: 'post',
            data: {modl: da},
            success: function(prix){
                 $this.closest(`#${id}`).find('#unitie').val(prix);
            }
        });
    });

});