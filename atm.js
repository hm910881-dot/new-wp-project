jQuery(document).ready(function($) {

    $('#atm-form').on('submit', function(e) {
        e.preventDefault();

        let msg = $('#atm-message').val();

        $.ajax({
            type: 'POST',
            url: atm_ajax.url,
            data: {
                action: 'atm_save_message',
                message: msg,
                nonce: atm_ajax.nonce
            },
            success: function(res){
                $('#atm-response').html('<div class="atm-success">تم الإرسال بنجاح</div>');
                $('#atm-message').val('');
            },
            error: function(){
                $('#atm-response').html('<div class="atm-error">حدث خطأ</div>');
            }
        });

    });

});
