// Client-side validation using jQuery. PHP repeats these checks on the server.
jQuery(function ($) {
  const $form = $('#registrationForm');
  const $message = $('#formMessage');

  // GitHub Pages only serves static files. The hosted preview keeps this demo
  // in the browser; the XAMPP copy submits the same form to process.php.
  if (window.location.hostname.endsWith('github.io')) {
    $('.privacy-note').text('Hosted preview: the result is prepared in this browser. Run the XAMPP version to process submissions with PHP.');
  }

  // Fill the separate result page for the public static preview.
  const $resultDetails = $('#resultDetails');
  if ($resultDetails.length) {
    const savedResult = sessionStorage.getItem('registrationPreview');
    sessionStorage.removeItem('registrationPreview');
    if (!savedResult) {
      window.location.replace('index.html');
      return;
    }
    try {
      const data = JSON.parse(savedResult);
      const labels = {
        full_name: 'Full name', email: 'Email address', phone: 'Phone number',
        dob: 'Date of birth', gender: 'Gender', address: 'Address',
        course: 'Course / department', qualification: 'Qualification'
      };
      Object.entries(labels).forEach(([key, label]) => {
        const $row = $('<div>').toggleClass('result-wide', key === 'address');
        $('<dt>').text(label).appendTo($row);
        $('<dd>').text(key === 'dob' ? new Date(data[key] + 'T00:00:00').toLocaleDateString(undefined, { year: 'numeric', month: 'long', day: 'numeric' }) : data[key]).appendTo($row);
        $row.appendTo($resultDetails);
      });
      $('#resultGreeting').text(data.full_name);
    } catch (error) {
      window.location.replace('index.html');
    }
    return;
  }

  function showError($field, message) {
    $field.addClass('invalid').attr('aria-invalid', 'true');
    $field.closest('.field').find('.field-error').first().text(message).addClass('visible');
  }

  function clearError($field) {
    $field.removeClass('invalid').removeAttr('aria-invalid');
    $field.closest('.field').find('.field-error').first().text('').removeClass('visible');
  }

  $form.on('submit', function (event) {
    let firstInvalid = null;
    $message.removeClass('visible').text('');

    $form.find('[required]').each(function () {
      const $field = $(this);
      const value = $.trim($field.val() || '');
      let error = '';

      if (!value) {
        error = 'This field is required.';
      } else if (this.name === 'full_name' && value.length < 2) {
        error = 'Enter your full name.';
      } else if (this.name === 'email' && !this.validity.valid) {
        error = 'Enter a valid email address.';
      } else if (this.name === 'phone' && !/^\+?[0-9\s()-]{7,20}$/.test(value)) {
        error = 'Enter a valid phone number.';
      } else if (this.name === 'dob' && value > new Date().toISOString().slice(0, 10)) {
        error = 'Date of birth cannot be in the future.';
      } else if (this.name === 'password' && (!/(?=.*[A-Za-z])(?=.*\d).{8,}/.test(value))) {
        error = 'Use at least 8 characters, including a letter and a number.';
      }

      if (error) {
        showError($field, error);
        if (!firstInvalid) firstInvalid = this;
      } else {
        clearError($field);
      }
    });

    if (firstInvalid) {
      event.preventDefault();
      $message.text('Please correct the highlighted fields and try again.').addClass('visible');
      firstInvalid.focus();
    } else if (window.location.hostname.endsWith('github.io')) {
      event.preventDefault();
      const submittedData = Object.fromEntries(new FormData(this).entries());
      delete submittedData.password; // Never save or show the password.
      sessionStorage.setItem('registrationPreview', JSON.stringify(submittedData));
      window.location.href = 'result.html';
    }
  });

  $form.on('input change', 'input, select, textarea', function () {
    clearError($(this));
    if (!$form.find('.field-error.visible').length) $message.removeClass('visible').text('');
  });

  $form.on('reset', function () {
    window.setTimeout(function () {
      $form.find('.invalid').removeClass('invalid').removeAttr('aria-invalid');
      $form.find('.field-error').text('').removeClass('visible');
      $message.removeClass('visible').text('');
    }, 0);
  });
});
