jQuery(document).ready(function($) {
    $('#onenotary-form').on('submit', function(e) {
        e.preventDefault();

        var form = $(this);
        var loading = $('.onenotary-loading');
        var sessionContainer = $('.onenotary-session');

        form.hide();
        loading.show();

        $.ajax({
            url: onenotary_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'create_notary_session',
                nonce: onenotary_ajax.nonce,
                name: $('#onenotary-name').val(),
                email: $('#onenotary-email').val(),
                title: $('input[name="title"]').val(),
                description: $('input[name="description"]').val(),
                redirect_url: $('input[name="redirect_url"]').val()
            },
            success: function(response) {
                if (response.success) {
                    loading.hide();
                    sessionContainer.show();
                    $('#onenotary-frame').attr('src', response.data.session_url);
                } else {
                    alert(response.data.message);
                    loading.hide();
                    form.show();
                }
            },
            error: function() {
                alert('An error occurred. Please try again.');
                loading.hide();
                form.show();
            }
        });
    });
});