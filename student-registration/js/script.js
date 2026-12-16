$(function () {
  var $form = $('#regForm');

  function setError($input, msg) {
    var $field = $input.closest('.field');
    $field.find('.err').text(msg);
    $field.find('input[type=text],input[type=email],input[type=tel],input[type=date],select,textarea').toggleClass('invalid', !!msg);
  }

  function validate() {
    var ok = true;
    function check(sel, test, msg) {
      var $el = $(sel);
      var val = $.trim($el.val());
      if (!test(val)) { setError($el, msg); ok = false; } else { setError($el, ''); }
    }
    check('#fullName', function (v) { return /^[A-Za-z][A-Za-z .'-]{1,59}$/.test(v); }, 'Enter your full name (letters only).');
    check('#dob', function (v) {
      if (!v) return false;
      var d = new Date(v), now = new Date();
      var age = now.getFullYear() - d.getFullYear();
      return d < now && age >= 15 && age <= 60;
    }, 'Enter a valid date of birth (age 15 to 60).');
    check('#phone', function (v) { return /^[6-9]\d{9}$/.test(v); }, 'Enter a valid 10-digit mobile number.');
    check('#email', function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); }, 'Enter a valid email address.');
    check('#address', function (v) { return v.length >= 10; }, 'Enter your address (at least 10 characters).');
    check('#course', function (v) { return v !== ''; }, 'Select a course.');
    check('#year', function (v) { return v !== ''; }, 'Select the year of admission.');

    var $gender = $('input[name=gender]');
    if (!$('input[name=gender]:checked').length) { $gender.closest('.field').find('.err').text('Select a gender.'); ok = false; }
    else { $gender.closest('.field').find('.err').text(''); }
    return ok;
  }

  $form.on('input change', 'input,select,textarea', function () {
    $('#formError').text('');
  });

  $form.on('submit', function (e) {
    e.preventDefault();
    if (!validate()) {
      $('#formError').text('Please fix the highlighted fields and try again.');
      return;
    }
    var $btn = $('#submitBtn').prop('disabled', true).text('Submitting…');
    $.ajax({
      url: 'submit.php',
      method: 'POST',
      data: $form.serialize(),
      dataType: 'json'
    }).done(function (res) {
      if (res.success) {
        $('#result').html(res.html).prop('hidden', false);
        $form.hide();
        $('html,body').animate({ scrollTop: $('#result').offset().top - 20 }, 300);
      } else {
        if (res.errors) {
          $.each(res.errors, function (name, msg) {
            setError($('[name="' + name + '"]').first(), msg);
          });
        }
        $('#formError').text(res.message || 'Submission failed. Please check your details.');
      }
    }).fail(function () {
      $('#formError').text('Could not reach the server. Please try again.');
    }).always(function () {
      $btn.prop('disabled', false).text('Register');
    });
  });

  $form.on('reset', function () {
    $('.err').text('');
    $('.invalid').removeClass('invalid');
    $('#formError').text('');
  });

  // Buttons inside the injected result card
  $('#result').on('click', '#newBtn', function () {
    $('#result').prop('hidden', true).empty();
    $form[0].reset();
    $form.show();
    $('html,body').animate({ scrollTop: 0 }, 200);
  }).on('click', '#printBtn', function () {
    window.print();
  });
});
