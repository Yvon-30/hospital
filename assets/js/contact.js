//Contact Form Validation
$('#working_form').submit(function() {
    var action = $(this).attr('action');

    $("#message").slideUp(750, function() {
        $('#message').hide();

        $('#submit')
            .before('<img src="" class="gig_loader" />')
            .attr('disabled', 'disabled');

        $.post(action, {
                name: $('#name').val(),
                email: $('#email').val(),
                establishment: $('#establishment').val(),
                phone: $('#phone').val(),
                comments: $('#comments').val(),
            },
            function(data) {
                document.getElementById('message').innerHTML = data;
                $('#message').slideDown('slow');
                $('img.gif_loader').fadeOut('slow', function() {
                    $(this).remove()
                });
                $('#submit').removeAttr('disabled');
                
                // Reset form on success
                if (data.match('success') != null) {
                    $('#working_form')[0].reset();
                }
            }
        ).fail(function() {
            // Handle AJAX errors
            $('#message').html('<div class="error_msg"><p>Erreur de connexion. Veuillez réessayer.</p></div>');
            $('#message').slideDown('slow');
            $('#submit').removeAttr('disabled');
            $('img.gif_loader').remove();
        });
    });

    return false;
});