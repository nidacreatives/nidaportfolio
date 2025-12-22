// contact AJAX (jQuery required)
$(document).ready(function () {
  $('.contact-form').on('submit', function (e) {
    e.preventDefault();
    var $form = $(this);
    $.ajax({
      url: 'contact.php',
      method: 'POST',
      data: $form.serialize(),
      success: function (res) {
        if (res.trim() === 'success') {
          $('#response-message')
            .text('Message sent successfully!')
            .css('color', 'green');
          $form[0].reset();
        } else {
          $('#response-message')
            .text('Failed to send message. Try again.')
            .css('color', 'red');
        }
      },
      error: function () {
        $('#response-message')
          .text('Server error. Try later.')
          .css('color', 'red');
      },
    });
  });
});
