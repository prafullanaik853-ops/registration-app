$(function () {
  const $form = $('#regForm');

  $form.on('submit', function (e) {
    e.preventDefault();
    $('#error').text('');
    $form.find('.invalid').removeClass('invalid');

    // Client-side validation
    const $bad = $form.find('input, select, textarea').filter(function () {
      return !this.checkValidity() || (this.required && !$.trim(this.value));
    });
    if ($bad.length) {
      $bad.addClass('invalid').first().trigger('focus');
      $('#error').text('Please correct the highlighted fields.');
      return;
    }

    const $btn = $form.find('button').prop('disabled', true);
    $.ajax({ url: 'submit.php', method: 'POST', data: $form.serialize(), dataType: 'json' })
      .done(function (res) {
        $('#regId').text(res.id);
        $('#details').empty();
        $.each(res.data, function (label, value) {
          // .text() prevents HTML/script injection
          $('#details').append($('<tr>').append($('<th>').text(label), $('<td>').text(value)));
        });
        $form.hide();
        $('#result').prop('hidden', false);
      })
      .fail(function (xhr) {
        const errors = xhr.responseJSON && xhr.responseJSON.errors;
        $('#error').text(errors ? errors.join(' ') : 'Could not reach the server. Please try again.');
      })
      .always(function () { $btn.prop('disabled', false); });
  });

  $('#print').on('click', function () { window.print(); });
  $('#again').on('click', function () {
    $form[0].reset();
    $('#result').prop('hidden', true);
    $form.show();
  });
});
